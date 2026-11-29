<?php

namespace App\Enums;

enum ListingStatus: string
{
    case Draft = 'draft';
    case PendingReview = 'pending_review';
    case Approved = 'approved';
    case Published = 'published';
    case Rejected = 'rejected';
    case Archived = 'archived';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draf',
            self::PendingReview => 'Menunggu Tinjauan',
            self::Approved => 'Disetujui',
            self::Published => 'Terbit',
            self::Rejected => 'Ditolak',
            self::Archived => 'Diarsipkan',
        };
    }
}
