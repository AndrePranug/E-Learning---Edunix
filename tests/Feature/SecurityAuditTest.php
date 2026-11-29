<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Course;
use App\Models\Order;
use App\Models\PayoutRequest;
use App\Models\User;
use App\Services\LedgerService;
use Database\Seeders\MarketplaceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecurityAuditTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(MarketplaceSeeder::class);
    }

    public function test_search_inputs_are_safe_against_sql_injection_payloads(): void
    {
        $payload = "' OR 1=1 --; DROP TABLE users; --";

        $this->get(route('courses.index', ['q' => $payload]))
            ->assertOk()
            ->assertSee('Tidak ada kelas yang sesuai');

        $this->get(route('products.index', ['q' => $payload]))
            ->assertOk();

        $this->get(route('mentors.index', ['q' => $payload]))
            ->assertOk();
    }

    public function test_xss_payload_in_course_title_is_escaped_in_blade_views(): void
    {
        $mentor = User::query()->where('email', 'raka.mentor@edunix.test')->firstOrFail();
        $category = Category::query()->firstOrFail();

        $xssTitle = '<script>alert("xss-audit")</script>Kelas Aman';

        $course = Course::factory()->published()->create([
            'mentor_id' => $mentor->id,
            'category_id' => $category->id,
            'title' => $xssTitle,
            'slug' => 'kelas-aman-xss-check',
        ]);

        $response = $this->get(route('courses.show', $course->slug))->assertOk();
        $response->assertDontSee('<script>alert("xss-audit")</script>', false);
        $response->assertSee('&lt;script&gt;alert(&quot;xss-audit&quot;)&lt;/script&gt;', false);
    }

    public function test_sensitive_fields_are_hidden_or_encrypted_in_models(): void
    {
        $user = User::query()->where('email', 'bagus.demo@edunix.test')->firstOrFail();
        $userArray = $user->toArray();
        $this->assertArrayNotHasKey('password', $userArray);
        $this->assertArrayNotHasKey('remember_token', $userArray);

        $payout = PayoutRequest::query()->firstOrFail();
        $payoutArray = $payout->toArray();
        $this->assertArrayNotHasKey('account_number', $payoutArray);
    }

    public function test_financial_ledger_reconciles_across_order_and_payout(): void
    {
        $admin = User::query()->where('email', 'admin@edunix.id')->firstOrFail();
        $mentor = User::query()->where('email', 'raka.mentor@edunix.test')->firstOrFail();
        $buyer = User::query()->where('email', 'bagus.demo@edunix.test')->firstOrFail();

        $course = Course::factory()->published()->create([
            'mentor_id' => $mentor->id,
            'price' => 200000,
            'discount_price' => null,
        ]);

        $this->actingAs($buyer)->post(route('commerce.cart.add'), ['item_type' => 'course', 'item_id' => $course->id]);
        $this->actingAs($buyer)->post(route('commerce.checkout.store'), [
            'payment_method' => 'bank_transfer',
            'terms' => '1',
        ]);

        $order = Order::query()->where('user_id', $buyer->id)->latest('id')->firstOrFail();
        $item = $order->items()->firstOrFail();

        $this->assertSame($order->total, $item->mentor_earnings + $item->platform_share);

        $payload = json_encode([
            'event_id' => 'evt-audit-001',
            'event_type' => 'payment.paid',
            'reference' => $order->payment_reference,
        ], JSON_THROW_ON_ERROR);
        $secret = (string) config('services.payment_gateway.webhook_secret', 'edunix-webhook-secret');
        $signature = hash_hmac('sha256', $payload, $secret);

        $this->call('POST', route('webhooks.payment'), [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_X_WEBHOOK_SIGNATURE' => $signature,
        ], $payload)->assertOk();

        $ledgerService = app(LedgerService::class);
        $balances = $ledgerService->mentorBalances($mentor);

        // Initial seeded 211.650 is matured; new 170.000 is in 7-day hold period.
        $this->assertSame(211650, $balances['available_balance']);
        $this->assertSame(170000, $balances['pending_balance']);
        $this->assertSame(37350 + $item->platform_share, $ledgerService->platformRevenueTotal());
    }
}
