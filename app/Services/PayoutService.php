<?php

namespace App\Services;

use App\Enums\LedgerEntryType;
use App\Enums\PayoutStatus;
use App\Models\LedgerEntry;
use App\Models\PayoutRequest;
use App\Models\User;
use App\Notifications\PayoutStatusNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PayoutService
{
    public function __construct(
        private readonly LedgerService $ledgerService,
        private readonly AuditService $auditService,
    ) {}

    /**
     * @throws ValidationException
     */
    public function requestPayout(
        User $mentor,
        int $amount,
        string $bankName,
        string $accountHolder,
        string $accountNumber,
    ): PayoutRequest {
        if ($amount <= 0) {
            throw ValidationException::withMessages([
                'amount' => 'Jumlah payout harus lebih dari 0.',
            ]);
        }

        return DB::transaction(function () use ($mentor, $amount, $bankName, $accountHolder, $accountNumber): PayoutRequest {
            $balances = $this->ledgerService->mentorBalances($mentor);

            $reserved = (int) PayoutRequest::query()
                ->where('mentor_id', $mentor->id)
                ->whereIn('status', [
                    PayoutStatus::Pending,
                    PayoutStatus::Approved,
                    PayoutStatus::Processing,
                ])
                ->lockForUpdate()
                ->sum('amount');

            $withdrawable = max(0, $balances['available_balance'] - $reserved);

            if ($amount > $withdrawable) {
                throw ValidationException::withMessages([
                    'amount' => 'Jumlah payout melebihi saldo tersedia yang dapat ditarik.',
                ]);
            }

            $payout = PayoutRequest::query()->create([
                'payout_number' => 'PO-'.now()->format('Ymd').'-'.Str::upper(Str::random(6)),
                'mentor_id' => $mentor->id,
                'amount' => $amount,
                'bank_name' => $bankName,
                'account_holder' => $accountHolder,
                'account_number' => $accountNumber,
                'status' => PayoutStatus::Pending,
                'requested_at' => now(),
            ]);

            $this->auditService->log($mentor, 'payout.requested', $payout, [
                'payout_number' => $payout->payout_number,
                'amount' => $payout->amount,
            ]);

            return $payout;
        });
    }

    /**
     * @throws ValidationException
     */
    public function approve(PayoutRequest $payout, User $admin, ?string $note = null): PayoutRequest
    {
        return DB::transaction(function () use ($payout, $admin, $note): PayoutRequest {
            $locked = PayoutRequest::query()->whereKey($payout->id)->lockForUpdate()->firstOrFail();

            if ($locked->status !== PayoutStatus::Pending) {
                throw ValidationException::withMessages([
                    'payout' => 'Hanya pengajuan payout berstatus pending yang dapat disetujui.',
                ]);
            }

            $locked->update([
                'status' => PayoutStatus::Approved,
                'reviewed_by' => $admin->id,
                'reviewed_at' => now(),
                'admin_note' => $note,
            ]);

            $this->auditService->log($admin, 'payout.approved', $locked, [
                'payout_number' => $locked->payout_number,
                'amount' => $locked->amount,
            ]);

            return $locked->fresh();
        });
    }

    /**
     * @throws ValidationException
     */
    public function reject(PayoutRequest $payout, User $admin, string $reason): PayoutRequest
    {
        return DB::transaction(function () use ($payout, $admin, $reason): PayoutRequest {
            $locked = PayoutRequest::query()->whereKey($payout->id)->lockForUpdate()->firstOrFail();

            if (! in_array($locked->status, [PayoutStatus::Pending, PayoutStatus::Approved], true)) {
                throw ValidationException::withMessages([
                    'payout' => 'Pengajuan payout ini tidak dapat ditolak pada status saat ini.',
                ]);
            }

            $locked->update([
                'status' => PayoutStatus::Rejected,
                'reviewed_by' => $admin->id,
                'reviewed_at' => now(),
                'rejection_reason' => $reason,
            ]);

            $this->auditService->log($admin, 'payout.rejected', $locked, [
                'payout_number' => $locked->payout_number,
                'reason' => $reason,
            ]);

            return $locked->fresh();
        });
    }

    /**
     * @throws ValidationException
     */
    public function markPaid(
        PayoutRequest $payout,
        User $admin,
        string $transferReference,
        ?string $note = null,
    ): PayoutRequest {
        return DB::transaction(function () use ($payout, $admin, $transferReference, $note): PayoutRequest {
            $locked = PayoutRequest::query()->whereKey($payout->id)->lockForUpdate()->firstOrFail();

            if (! in_array($locked->status, [PayoutStatus::Pending, PayoutStatus::Approved, PayoutStatus::Processing], true)) {
                throw ValidationException::withMessages([
                    'payout' => 'Payout ini sudah diproses atau tidak valid untuk dibayarkan.',
                ]);
            }

            $alreadyHasLedger = LedgerEntry::query()
                ->where('payout_request_id', $locked->id)
                ->where('entry_type', LedgerEntryType::Payout)
                ->exists();

            if ($alreadyHasLedger) {
                throw ValidationException::withMessages([
                    'payout' => 'Payout ini sudah tercatat dalam buku besar.',
                ]);
            }

            $locked->update([
                'status' => PayoutStatus::Paid,
                'reviewed_by' => $locked->reviewed_by ?? $admin->id,
                'reviewed_at' => $locked->reviewed_at ?? now(),
                'transfer_reference' => $transferReference,
                'paid_at' => now(),
                'admin_note' => $note ?? $locked->admin_note,
            ]);

            LedgerEntry::query()->create([
                'user_id' => $locked->mentor_id,
                'entry_type' => LedgerEntryType::Payout,
                'amount' => -$locked->amount,
                'payout_request_id' => $locked->id,
                'available_at' => now(),
                'description' => "Payout {$locked->payout_number} (Ref: {$transferReference})",
                'metadata' => [
                    'transfer_reference' => $transferReference,
                    'bank_name' => $locked->bank_name,
                ],
                'created_by' => $admin->id,
            ]);

            $this->auditService->log($admin, 'payout.paid', $locked, [
                'payout_number' => $locked->payout_number,
                'amount' => $locked->amount,
                'transfer_reference' => $transferReference,
            ]);

            $locked->mentor?->notify(new PayoutStatusNotification($locked));

            return $locked->fresh();
        });
    }
}
