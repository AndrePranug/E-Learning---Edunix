<?php

namespace App\Services;

use App\Enums\CourseLevel;
use App\Enums\ProductType;
use App\Models\Banner;
use App\Models\Category;
use App\Models\CmsPage;
use App\Models\Course;
use App\Models\HomepageSection;
use App\Models\MentorProfile;
use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class PublicCatalogService
{
    /**
     * @return Collection<int, Category>
     */
    public function activeCategories(?string $type = null): Collection
    {
        return Category::query()
            ->active()
            ->when($type !== null && $type !== '', fn (Builder $query) => $query->where('type', $type))
            ->get();
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return LengthAwarePaginator<int, Course>
     */
    public function paginatePublishedCourses(array $filters = [], int $perPage = 6): LengthAwarePaginator
    {
        $query = Course::query()
            ->published()
            ->with(['category', 'mentor.mentorProfile'])
            ->search($filters['q'] ?? null);

        $categorySlug = (string) ($filters['kategori'] ?? '');
        if ($categorySlug !== '') {
            $query->whereHas('category', fn (Builder $q) => $q->where('slug', $categorySlug));
        }

        $level = (string) ($filters['level'] ?? '');
        if ($level !== '' && CourseLevel::tryFrom($level) !== null) {
            $query->where('level', $level);
        }

        $priceFilter = (string) ($filters['harga'] ?? '');
        if ($priceFilter === 'diskon') {
            $query->whereNotNull('discount_price');
        } elseif ($priceFilter === 'hemat') {
            $query->whereRaw('COALESCE(discount_price, price) <= ?', [250000]);
        }

        $sort = (string) ($filters['urutkan'] ?? 'terbaru');
        match ($sort) {
            'harga-terendah' => $query->orderByRaw('COALESCE(discount_price, price) asc'),
            'harga-tertinggi' => $query->orderByRaw('COALESCE(discount_price, price) desc'),
            default => $query->orderByDesc('is_featured')->orderByDesc('published_at'),
        };

        return $query->paginate($perPage)->withQueryString();
    }

    public function findPublishedCourseBySlug(string $slug): ?Course
    {
        return Course::query()
            ->published()
            ->with(['category', 'mentor.mentorProfile'])
            ->where('slug', $slug)
            ->first();
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return LengthAwarePaginator<int, Product>
     */
    public function paginatePublishedProducts(array $filters = [], int $perPage = 6): LengthAwarePaginator
    {
        $query = Product::query()
            ->published()
            ->with(['category', 'mentor.mentorProfile'])
            ->search($filters['q'] ?? null);

        $categorySlug = (string) ($filters['kategori'] ?? '');
        if ($categorySlug !== '') {
            $query->whereHas('category', fn (Builder $q) => $q->where('slug', $categorySlug));
        }

        $type = (string) ($filters['tipe'] ?? '');
        if ($type === 'bundle') {
            $query->where('is_bundle', true);
        } elseif ($type !== '' && ProductType::tryFrom($type) !== null) {
            $query->where('product_type', $type);
        }

        $sort = (string) ($filters['urutkan'] ?? 'terbaru');
        match ($sort) {
            'harga-terendah' => $query->orderByRaw('COALESCE(discount_price, price) asc'),
            'harga-tertinggi' => $query->orderByRaw('COALESCE(discount_price, price) desc'),
            default => $query->orderByDesc('is_featured')->orderByDesc('published_at'),
        };

        return $query->paginate($perPage)->withQueryString();
    }

    public function findPublishedProductBySlug(string $slug): ?Product
    {
        return Product::query()
            ->published()
            ->with(['category', 'mentor.mentorProfile'])
            ->where('slug', $slug)
            ->first();
    }

    /**
     * @return Collection<int, MentorProfile>
     */
    public function approvedMentors(?string $search = null): Collection
    {
        $term = trim((string) $search);

        return MentorProfile::query()
            ->approved()
            ->when($term !== '', function (Builder $query) use ($term): void {
                $query->where(function (Builder $sub) use ($term): void {
                    $sub->where('display_name', 'like', "%{$term}%")
                        ->orWhere('expertise', 'like', "%{$term}%")
                        ->orWhere('bio', 'like', "%{$term}%");
                });
            })
            ->withCount([
                'courses' => fn (Builder $q) => $q->published(),
                'products' => fn (Builder $q) => $q->published(),
            ])
            ->orderBy('display_name')
            ->get();
    }

    public function findApprovedMentorBySlug(string $slug): ?MentorProfile
    {
        return MentorProfile::query()
            ->approved()
            ->with([
                'courses' => fn ($q) => $q->published()->with('category')->orderByDesc('published_at'),
                'products' => fn ($q) => $q->published()->with('category')->orderByDesc('published_at'),
            ])
            ->where('slug', $slug)
            ->first();
    }

    /**
     * @return array<string, mixed>
     */
    public function homepageData(): array
    {
        return [
            'banners' => Banner::query()->active('hero')->get(),
            'sections' => HomepageSection::query()->visible()->get()->keyBy('key'),
            'categories' => $this->activeCategories(),
            'featured_courses' => Course::query()
                ->published()
                ->featured()
                ->with(['category', 'mentor.mentorProfile'])
                ->orderByDesc('published_at')
                ->limit(6)
                ->get(),
            'featured_products' => Product::query()
                ->published()
                ->featured()
                ->with(['category', 'mentor.mentorProfile'])
                ->orderByDesc('published_at')
                ->limit(6)
                ->get(),
            'mentors' => $this->approvedMentors()->take(4),
        ];
    }

    public function findPublishedCmsPage(string $slug): ?CmsPage
    {
        return CmsPage::query()
            ->published()
            ->where('slug', $slug)
            ->first();
    }
}
