<?php

namespace Tests\Feature;

use App\Enums\EnrollmentStatus;
use App\Enums\ListingStatus;
use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Cart;
use App\Models\Course;
use App\Models\DownloadEntitlement;
use App\Models\Enrollment;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CommerceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);
    }

    public function test_buyer_can_add_published_items_to_cart_and_checkout_with_server_side_pricing(): void
    {
        $buyer = User::factory()->buyer()->create();
        $course = Course::factory()->published()->create(['price' => 300000, 'discount_price' => 250000]);
        $product = Product::factory()->published()->create(['price' => 100000, 'discount_price' => null]);
        $draftCourse = Course::factory()->create(['status' => ListingStatus::Draft]);

        $this->actingAs($buyer)
            ->post(route('commerce.cart.add'), ['item_type' => 'course', 'item_id' => $draftCourse->id])
            ->assertSessionHasErrors('item');

        $this->actingAs($buyer)
            ->post(route('commerce.cart.add'), ['item_type' => 'course', 'item_id' => $course->id])
            ->assertRedirect();

        $this->actingAs($buyer)
            ->post(route('commerce.cart.add'), ['item_type' => 'product', 'item_id' => $product->id])
            ->assertRedirect();

        $this->actingAs($buyer)
            ->post(route('commerce.checkout.store'), [
                'payment_method' => 'bank_transfer',
                'terms' => '1',
            ])
            ->assertRedirect(route('checkout.pending'));

        $order = Order::query()->where('user_id', $buyer->id)->with(['items', 'payments'])->firstOrFail();
        $this->assertSame(400000, $order->subtotal);
        $this->assertSame(50000, $order->discount);
        $this->assertSame(350000, $order->total);
        $this->assertSame(OrderStatus::AwaitingPayment, $order->order_status);
        $this->assertCount(2, $order->items);
        $this->assertCount(1, $order->payments);

        $cart = Cart::query()->where('user_id', $buyer->id)->firstOrFail();
        $this->assertCount(0, $cart->items);

        $this->assertDatabaseCount('enrollments', 0);
        $this->assertDatabaseCount('download_entitlements', 0);
    }

    public function test_payment_webhook_verifies_signature_grants_access_and_is_idempotent(): void
    {
        $buyer = User::factory()->buyer()->create();
        $course = Course::factory()->published()->create(['price' => 200000]);
        $product = Product::factory()->published()->create(['price' => 100000]);

        $this->actingAs($buyer)->post(route('commerce.cart.add'), ['item_type' => 'course', 'item_id' => $course->id]);
        $this->actingAs($buyer)->post(route('commerce.cart.add'), ['item_type' => 'product', 'item_id' => $product->id]);
        $this->actingAs($buyer)->post(route('commerce.checkout.store'), [
            'payment_method' => 'virtual_account',
            'terms' => '1',
        ]);

        $order = Order::query()->where('user_id', $buyer->id)->firstOrFail();

        $payload = [
            'event_id' => 'evt-paid-001',
            'event_type' => 'payment.paid',
            'reference' => $order->payment_reference,
        ];
        $jsonBody = json_encode($payload, JSON_THROW_ON_ERROR);
        $secret = (string) config('services.payment_gateway.webhook_secret', 'edunix-webhook-secret');
        $validSignature = hash_hmac('sha256', $jsonBody, $secret);

        $this->call('POST', route('webhooks.payment'), [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_X_WEBHOOK_SIGNATURE' => 'invalid-signature',
        ], $jsonBody)->assertStatus(401);

        $this->call('POST', route('webhooks.payment'), [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_X_WEBHOOK_SIGNATURE' => $validSignature,
        ], $jsonBody)
            ->assertOk()
            ->assertJsonPath('status', 'processed');

        $order->refresh();
        $this->assertSame(OrderStatus::Paid, $order->order_status);
        $this->assertSame(PaymentStatus::Paid, $order->payment_status);

        $this->assertDatabaseHas(Enrollment::class, [
            'user_id' => $buyer->id,
            'course_id' => $course->id,
            'order_id' => $order->id,
            'status' => EnrollmentStatus::Active->value,
        ]);

        $this->assertDatabaseHas(DownloadEntitlement::class, [
            'user_id' => $buyer->id,
            'product_id' => $product->id,
            'order_id' => $order->id,
            'status' => EnrollmentStatus::Active->value,
        ]);

        $this->call('POST', route('webhooks.payment'), [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_X_WEBHOOK_SIGNATURE' => $validSignature,
        ], $jsonBody)
            ->assertOk()
            ->assertJsonPath('status', 'duplicate_ignored');

        $this->assertDatabaseCount('enrollments', 1);
        $this->assertDatabaseCount('download_entitlements', 1);
    }

    public function test_admin_can_refund_paid_order_and_revoke_access_while_non_admin_is_blocked(): void
    {
        $buyer = User::factory()->buyer()->create();
        $stranger = User::factory()->buyer()->create();
        $admin = User::factory()->admin()->create();
        $course = Course::factory()->published()->create(['price' => 250000]);

        $this->actingAs($buyer)->post(route('commerce.cart.add'), ['item_type' => 'course', 'item_id' => $course->id]);
        $this->actingAs($buyer)->post(route('commerce.checkout.store'), [
            'payment_method' => 'qris',
            'terms' => '1',
        ]);

        $order = Order::query()->where('user_id', $buyer->id)->firstOrFail();

        $payload = [
            'event_id' => 'evt-paid-002',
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

        $this->actingAs($buyer)->get(route('commerce.orders.show', $order))->assertOk();
        $this->actingAs($stranger)->get(route('commerce.orders.show', $order))->assertForbidden();

        $this->actingAs($buyer)
            ->post(route('admin.orders.refund', $order), [
                'amount' => 250000,
                'reason' => 'Permintaan pembeli',
            ])
            ->assertForbidden();

        $this->actingAs($admin)
            ->post(route('admin.orders.refund', $order), [
                'amount' => 250000,
                'reason' => 'Disetujui sesuai kebijakan 7 hari',
                'revoke_access' => true,
            ])
            ->assertRedirect();

        $order->refresh();
        $this->assertSame(OrderStatus::Refunded, $order->order_status);
        $this->assertSame(PaymentStatus::Refunded, $order->payment_status);

        $enrollment = Enrollment::query()->where('user_id', $buyer->id)->where('course_id', $course->id)->firstOrFail();
        $this->assertSame(EnrollmentStatus::Revoked, $enrollment->status);
    }
}
