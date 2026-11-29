<?php

namespace Tests\Feature;

use App\Enums\LedgerEntryType;
use App\Enums\PayoutStatus;
use App\Models\AuditLog;
use App\Models\LedgerEntry;
use App\Models\PayoutRequest;
use App\Models\User;
use App\Services\LedgerService;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PayoutTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);
    }

    public function test_mentor_cannot_request_payout_exceeding_available_or_reserved_balance(): void
    {
        $mentor = User::factory()->mentor()->create();
        $admin = User::factory()->admin()->create();

        app(LedgerService::class)->recordAdjustment($mentor, 100000, 'Saldo tersedia awal', $admin);

        $this->actingAs($mentor)
            ->post(route('mentor.manage.payouts.store'), [
                'amount' => 150000,
                'bank_name' => 'BCA',
                'account_holder' => 'Mentor Satu',
                'account_number' => '1234567890',
            ])
            ->assertSessionHasErrors('amount');

        $this->actingAs($mentor)
            ->post(route('mentor.manage.payouts.store'), [
                'amount' => 70000,
                'bank_name' => 'BCA',
                'account_holder' => 'Mentor Satu',
                'account_number' => '1234567890',
            ])
            ->assertRedirect();

        // Remaining withdrawable is 30.000; requesting 50.000 must fail.
        $this->actingAs($mentor)
            ->post(route('mentor.manage.payouts.store'), [
                'amount' => 50000,
                'bank_name' => 'BCA',
                'account_holder' => 'Mentor Satu',
                'account_number' => '1234567890',
            ])
            ->assertSessionHasErrors('amount');

        $this->actingAs($mentor)
            ->get(route('mentor.manage.payouts.index'))
            ->assertOk()
            ->assertJsonPath('payouts.0.masked_account_number', '******7890');
    }

    public function test_admin_payout_approval_completion_prevents_duplicate_and_updates_ledger_and_audit(): void
    {
        $mentor = User::factory()->mentor()->create();
        $admin = User::factory()->admin()->create();

        $ledgerService = app(LedgerService::class);
        $ledgerService->recordAdjustment($mentor, 200000, 'Saldo siap tarik', $admin);

        $this->actingAs($mentor)
            ->post(route('mentor.manage.payouts.store'), [
                'amount' => 120000,
                'bank_name' => 'Mandiri',
                'account_holder' => 'Mentor Dua',
                'account_number' => '9988776655',
            ])
            ->assertRedirect();

        $payout = PayoutRequest::query()->where('mentor_id', $mentor->id)->firstOrFail();

        $this->actingAs($mentor)
            ->post(route('admin.payouts.approve', $payout))
            ->assertForbidden();

        $this->actingAs($admin)
            ->post(route('admin.payouts.approve', $payout), [
                'admin_note' => 'Disetujui batch mingguan',
            ])
            ->assertRedirect();

        $this->assertSame(PayoutStatus::Approved, $payout->fresh()->status);

        $this->actingAs($admin)
            ->post(route('admin.payouts.mark-paid', $payout), [
                'transfer_reference' => 'TRF-20261129-001',
                'admin_note' => 'Transfer berhasil',
            ])
            ->assertRedirect();

        $payout->refresh();
        $this->assertSame(PayoutStatus::Paid, $payout->status);
        $this->assertSame('TRF-20261129-001', $payout->transfer_reference);
        $this->assertNotNull($payout->paid_at);

        $balances = $ledgerService->mentorBalances($mentor);
        $this->assertSame(80000, $balances['available_balance']);
        $this->assertSame(120000, $balances['paid_balance']);

        $this->assertDatabaseHas(LedgerEntry::class, [
            'user_id' => $mentor->id,
            'payout_request_id' => $payout->id,
            'entry_type' => LedgerEntryType::Payout->value,
            'amount' => -120000,
        ]);

        // Duplicate mark-paid must be rejected.
        $this->actingAs($admin)
            ->post(route('admin.payouts.mark-paid', $payout), [
                'transfer_reference' => 'TRF-DUPLICATE',
            ])
            ->assertSessionHasErrors('payout');

        $this->assertDatabaseHas(AuditLog::class, [
            'action' => 'payout.paid',
            'entity_id' => $payout->id,
        ]);
    }

    public function test_admin_can_reject_payout_releasing_reserved_balance(): void
    {
        $mentor = User::factory()->mentor()->create();
        $admin = User::factory()->admin()->create();

        app(LedgerService::class)->recordAdjustment($mentor, 100000, 'Saldo awal', $admin);

        $this->actingAs($mentor)->post(route('mentor.manage.payouts.store'), [
            'amount' => 100000,
            'bank_name' => 'BNI',
            'account_holder' => 'Mentor Tiga',
            'account_number' => '1122334455',
        ]);

        $payout = PayoutRequest::query()->where('mentor_id', $mentor->id)->firstOrFail();

        $this->actingAs($admin)
            ->post(route('admin.payouts.reject', $payout), [
                'rejection_reason' => 'Nomor rekening tidak sesuai nama pemilik.',
            ])
            ->assertRedirect();

        $this->assertSame(PayoutStatus::Rejected, $payout->fresh()->status);

        // Mentor can now re-request the 100.000 balance.
        $this->actingAs($mentor)
            ->post(route('mentor.manage.payouts.store'), [
                'amount' => 100000,
                'bank_name' => 'BNI',
                'account_holder' => 'Mentor Tiga',
                'account_number' => '1122334499',
            ])
            ->assertRedirect();

        $this->assertSame(2, PayoutRequest::query()->where('mentor_id', $mentor->id)->count());
    }
}
