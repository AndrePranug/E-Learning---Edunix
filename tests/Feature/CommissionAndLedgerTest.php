<?php

namespace Tests\Feature;

use App\Enums\LedgerEntryType;
use App\Models\Course;
use App\Models\LedgerEntry;
use App\Models\Order;
use App\Models\User;
use App\Services\LedgerService;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CommissionAndLedgerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);
    }

    public function test_commission_snapshot_is_preserved_when_rules_change_later(): void
    {
        $admin = User::factory()->admin()->create();
        $mentor = User::factory()->mentor()->create();
        $buyer = User::factory()->buyer()->create();
        $course = Course::factory()->published()->create([
            'mentor_id' => $mentor->id,
            'price' => 100000,
            'discount_price' => 10000,
        ]);

        // Wait: discount_price is the sale price in our model (Rp90.000).
        $course->update(['price' => 100000, 'discount_price' => 90000]);

        $this->actingAs($mentor)
            ->post(route('admin.commissions.default'), [
                'mentor_percentage' => 80,
                'hold_days' => 7,
            ])
            ->assertForbidden();

        $this->actingAs($admin)
            ->post(route('admin.commissions.default'), [
                'mentor_percentage' => 70,
                'hold_days' => 7,
            ])
            ->assertRedirect();

        $this->actingAs($admin)
            ->post(route('admin.commissions.course', $course), [
                'mentor_percentage' => 80,
            ])
            ->assertRedirect();

        $this->actingAs($buyer)->post(route('commerce.cart.add'), ['item_type' => 'course', 'item_id' => $course->id]);
        $this->actingAs($buyer)->post(route('commerce.checkout.store'), [
            'payment_method' => 'bank_transfer',
            'terms' => '1',
        ]);

        $order = Order::query()->where('user_id', $buyer->id)->with('items')->firstOrFail();
        $item = $order->items->firstOrFail();

        $this->assertSame(80, $item->commission_percentage);
        $this->assertSame(72000, $item->mentor_earnings);
        $this->assertSame(18000, $item->platform_share);

        // Change override to 50% after order creation; snapshot must not change.
        $this->actingAs($admin)
            ->post(route('admin.commissions.course', $course), [
                'mentor_percentage' => 50,
            ])
            ->assertRedirect();

        $item->refresh();
        $this->assertSame(80, $item->commission_percentage);
        $this->assertSame(72000, $item->mentor_earnings);
        $this->assertSame(18000, $item->platform_share);
    }

    public function test_ledger_tracks_hold_period_maturation_refunds_and_adjustments(): void
    {
        $admin = User::factory()->admin()->create();
        $mentor = User::factory()->mentor()->create();
        $buyer = User::factory()->buyer()->create();
        $course = Course::factory()->published()->create([
            'mentor_id' => $mentor->id,
            'price' => 100000,
            'discount_price' => 90000,
        ]);

        $this->actingAs($admin)->post(route('admin.commissions.default'), [
            'mentor_percentage' => 70,
            'hold_days' => 7,
        ]);

        $this->actingAs($buyer)->post(route('commerce.cart.add'), ['item_type' => 'course', 'item_id' => $course->id]);
        $this->actingAs($buyer)->post(route('commerce.checkout.store'), [
            'payment_method' => 'qris',
            'terms' => '1',
        ]);

        $order = Order::query()->where('user_id', $buyer->id)->firstOrFail();

        $payload = [
            'event_id' => 'evt-ledger-001',
            'event_type' => 'payment.paid',
            'reference' => $order->payment_reference,
        ];
        $jsonBody = json_encode($payload, JSON_THROW_ON_ERROR);
        $secret = (string) config('services.payment_gateway.webhook_secret', 'edunix-webhook-secret');
        $signature = hash_hmac('sha256', $jsonBody, $secret);

        $this->call('POST', route('webhooks.payment'), [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_X_WEBHOOK_SIGNATURE' => $signature,
        ], $jsonBody)->assertOk();

        $ledgerService = app(LedgerService::class);

        $balancesDuringHold = $ledgerService->mentorBalances($mentor);
        $this->assertSame(63000, $balancesDuringHold['pending_balance']);
        $this->assertSame(0, $balancesDuringHold['available_balance']);
        $this->assertSame(27000, $ledgerService->platformRevenueTotal());

        $this->travel(8)->days();

        $balancesAfterHold = $ledgerService->mentorBalances($mentor);
        $this->assertSame(0, $balancesDuringHold['available_balance']);
        $this->assertSame(0, $balancesAfterHold['pending_balance']);
        $this->assertSame(63000, $balancesAfterHold['available_balance']);

        $this->actingAs($mentor)
            ->get(route('mentor.manage.earnings.summary'))
            ->assertOk()
            ->assertJsonPath('balances.available_balance', 63000);

        $ledgerService->recordAdjustment($mentor, 5000, 'Bonus ketercapaian target', $admin);
        $this->assertSame(68000, $ledgerService->mentorBalances($mentor)['available_balance']);

        $this->actingAs($admin)->post(route('admin.orders.refund', $order), [
            'amount' => 90000,
            'reason' => 'Refund penuh',
        ])->assertRedirect();

        // History is preserved (not deleted), net balances reflect the refund deduction.
        $this->assertSame(5000, $ledgerService->mentorBalances($mentor)['available_balance']);
        $this->assertSame(0, $ledgerService->platformRevenueTotal());
        $this->assertTrue(
            LedgerEntry::query()->where('entry_type', LedgerEntryType::MentorEarning)->where('user_id', $mentor->id)->exists()
        );
    }
}
