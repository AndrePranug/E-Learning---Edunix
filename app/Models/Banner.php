<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['title', 'subtitle', 'cta_label', 'cta_url', 'image_path', 'placement', 'is_active', 'sort_order'])]
class Banner extends Model
{
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /**
     * @param  Builder<Banner>  $query
     */
    public function scopeActive(Builder $query, ?string $placement = null): void
    {
        $query->where('is_active', true)
            ->when($placement !== null, fn (Builder $q) => $q->where('placement', $placement))
            ->orderBy('sort_order');
    }
}
