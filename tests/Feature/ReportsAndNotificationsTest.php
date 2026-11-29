<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Order;
use App\Models\PayoutRequest;
use App\Models\User;
use App\Notifications\ListingModerationNotification;
use App\Notifications\PaymentConfirmedNotification;
use App\Notifications\PayoutStatusNotification;
use App\Services\LedgerService;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class ReportsAndNotificationsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);
    }

    public function test_admin_and_mentor_can_view_and_export_scoped_sales_reports(): void
    {
        $admin = User::factory()->admin()->create();
        $mentorA = User::factory()->mentor()->create();
        $mentorB = User::factory()->mentor()->create();
        $buyer = User::factory()->buyer()->create();

        $courseA = Course::factory()->published()->create(['mentor_id' => $mentorA->id, 'price' => 200000]);
        $courseB = Course::factory()->published()->create(['mentor_id' => $mentorB->id, 'price' => 300000]);

        $this->actingAs($buyer)->post(route('commerce.cart.add'), ['item_type' => 'course', 'item_id' => $courseA->id]);
        $this->actingAs($buyer)->post(route('commerce.cart.add'), ['item_type' => 'course', 'item_id' => $courseB->id]);
        $this->actingAs($buyer)->post(route('commerce.checkout.store'), [
            'payment_method' => 'bank_transfer',
            'terms' => '1',
        ]);

        $order = Order::query()->where('user_id', $buyer->id)->firstOrFail();

        $payload = json_encode([
            'event_id' => 'evt-report-001',
            'event_type' => 'payment.paid',
            'reference' => $order->payment_reference,
        ], JSON_THROW_ON_ERROR);
        $secret = (string) config('services.payment_gateway.webhook_secret', 'edunix-webhook-secret');
        $signature = hash_hmac('sha256', $payload, $secret);

        $this->call('POST', route('webhooks.payment'), [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_X_WEBHOOK_SIGNATURE' => $signature,
        ], $payload)->assertOk();

        $this->actingAs($mentorA)
            ->get(route('admin.manage.reports.sales'))
            ->assertForbidden();

        $this->actingAs($admin)
            ->get(route('admin.manage.reports.sales', ['start_date' => now()->toDateString(), 'end_date' => now()->toDateString()]))
            ->assertOk()
            ->assertJsonPath('sales.total_orders', 1)
            ->assertJsonPath('sales.net_sales', 500000);

        $csvAdmin = $this->actingAs($admin)
            ->get(route('admin.manage.reports.sales.export'))
            ->assertOk()
            ->assertHeader('content-disposition', 'attachment; filename=laporan-penjualan-admin.csv');

        $this->assertStringContainsString($order->order_number, $csvAdmin->streamedContent());

        // Mentor A only sees their own 200.000 sale, not Mentor B's 300.000 sale.
        $this->actingAs($mentorA)
            ->get(route('mentor.manage.reports.sales'))
            ->assertOk()
            ->assertJsonPath('total_items_sold', 1)
            ->assertJsonPath('gross_sales', 200000);

        $csvMentor = $this->actingAs($mentorA)
            ->get(route('mentor.manage.reports.sales.export'))
            ->assertOk();

        $this->assertStringContainsString($courseA->title, $csvMentor->streamedContent());
        $this->assertStringNotContainsString($courseB->title, $csvMentor->streamedContent());
    }

    public function test_notifications_are_sent_on_payment_moderation_and_payout_without_duplicates(): void
    {
        Notification::fake();

        $admin = User::factory()->admin()->create();
        $mentor = User::factory()->mentor()->create();
        $buyer = User::factory()->buyer()->create();
        $course = Course::factory()->published()->create(['mentor_id' => $mentor->id, 'price' => 150000]);

        $this->actingAs($buyer)->post(route('commerce.cart.add'), ['item_type' => 'course', 'item_id' => $course->id]);
        $this->actingAs($buyer)->post(route('commerce.checkout.store'), [
            'payment_method' => 'qris',
            'terms' => '1',
        ]);

        $order = Order::query()->where('user_id', $buyer->id)->firstOrFail();

        $payload = json_encode([
            'event_id' => 'evt-notif-001',
            'event_type' => 'payment.paid',
            'reference' => $order->payment_reference,
        ], JSON_THROW_ON_ERROR);
        $secret = (string) config('services.payment_gateway.webhook_secret', 'edunix-webhook-secret');
        $signature = hash_hmac('sha256', $payload, $secret);

        // Send twice to ensure duplicate webhook does not resend notification.
        $this->call('POST', route('webhooks.payment'), [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_X_WEBHOOK_SIGNATURE' => $signature,
        ], $payload)->assertOk();

        $this->call('POST', route('webhooks.payment'), [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_X_WEBHOOK_SIGNATURE' => $signature,
        ], $payload)->assertOk();

        Notification::assertSentToTimes($buyer, PaymentConfirmedNotification::class, 1);

        $pendingCourse = Course::factory()->create(['mentor_id' => $mentor->id]);
        $this->actingAs($admin)->post(route('admin.courses.approve', $pendingCourse))->assertRedirect();
        Notification::assertSentTo($mentor, ListingModerationNotification::class);

        app(LedgerService::class)->recordAdjustment($mentor, 100000, 'Saldo siap payout', $admin);
        $this->actingAs($mentor)->post(route('mentor.manage.payouts.store'), [
            'amount' => 100000,
            'bank_name' => 'BCA',
            'account_holder' => 'Mentor Test',
            'account_number' => '1234567890',
        ]);

        $payout = PayoutRequest::query()->where('mentor_id', $mentor->id)->firstOrFail();
        $this->actingAs($admin)->post(route('admin.payouts.mark-paid', $payout), [
            'transfer_reference' => 'TRF-NOTIF-001',
        ])->assertRedirect();

        Notification::assertSentTo($mentor, PayoutStatusNotification::class);
    }
}
