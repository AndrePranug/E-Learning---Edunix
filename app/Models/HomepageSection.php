<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['key', 'title', 'subtitle', 'is_visible', 'sort_order', 'payload'])]
class HomepageSection extends Model
{
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_visible' => 'boolean',
            'sort_order' => 'integer',
            'payload' => 'array',
        ];
    }

    /**
     * @param  Builder<HomepageSection>  $query
     */
    public function scopeVisible(Builder $query): void
    {
        $query->where('is_visible', true)->orderBy('sort_order');
    }
}
