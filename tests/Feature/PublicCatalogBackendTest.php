<?php

namespace Tests\Feature;

use App\Enums\CourseLevel;
use App\Enums\ListingStatus;
use App\Enums\MentorStatus;
use App\Models\Banner;
use App\Models\Category;
use App\Models\CmsPage;
use App\Models\Course;
use App\Models\HomepageSection;
use App\Models\MentorProfile;
use App\Models\Product;
use App\Models\User;
use App\Services\PublicCatalogService;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicCatalogBackendTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);
    }

    public function test_only_admin_can_manage_categories_and_non_empty_category_cannot_be_deleted(): void
    {
        $admin = User::factory()->admin()->create();
        $buyer = User::factory()->buyer()->create();

        $this->actingAs($buyer)
            ->post(route('admin.categories.store'), ['name' => 'Pemrograman'])
            ->assertForbidden();

        $this->actingAs($admin)
            ->post(route('admin.categories.store'), [
                'name' => 'Pemrograman Web',
                'type' => 'course',
                'sort_order' => 1,
            ])
            ->assertRedirect();

        $category = Category::query()->where('slug', 'pemrograman-web')->firstOrFail();

        $this->actingAs($admin)
            ->put(route('admin.categories.update', $category), [
                'name' => 'Pengembangan Web',
                'slug' => 'pengembangan-web',
                'type' => 'course',
                'is_active' => true,
            ])
            ->assertRedirect();

        $this->assertSame('Pengembangan Web', $category->fresh()->name);

        Course::factory()->published()->create(['category_id' => $category->id]);

        $this->actingAs($admin)
            ->delete(route('admin.categories.destroy', $category))
            ->assertSessionHasErrors('category');

        $emptyCategory = Category::factory()->create();

        $this->actingAs($admin)
            ->delete(route('admin.categories.destroy', $emptyCategory))
            ->assertRedirect();

        $this->assertDatabaseMissing('categories', ['id' => $emptyCategory->id]);
    }

    public function test_public_catalog_service_only_returns_published_courses_and_filters_correctly(): void
    {
        $categoryWeb = Category::factory()->create(['slug' => 'web-dev', 'name' => 'Web Dev']);
        $categoryData = Category::factory()->create(['slug' => 'data-science', 'name' => 'Data Science']);

        $publishedLaravel = Course::factory()->published()->featured()->create([
            'category_id' => $categoryWeb->id,
            'title' => 'Laravel 13 Marketplace',
            'slug' => 'laravel-13-marketplace',
            'level' => CourseLevel::Intermediate,
            'price' => 300000,
            'discount_price' => 200000,
        ]);

        Course::factory()->published()->create([
            'category_id' => $categoryData->id,
            'title' => 'SQL Dasar',
            'level' => CourseLevel::Beginner,
            'price' => 150000,
        ]);

        $draftCourse = Course::factory()->create([
            'category_id' => $categoryWeb->id,
            'title' => 'Draft Hidden Course',
            'slug' => 'draft-hidden-course',
            'status' => ListingStatus::Draft,
        ]);

        $service = app(PublicCatalogService::class);

        $allPublished = $service->paginatePublishedCourses();
        $this->assertSame(2, $allPublished->total());

        $filtered = $service->paginatePublishedCourses([
            'q' => 'Laravel',
            'kategori' => 'web-dev',
            'level' => 'intermediate',
            'harga' => 'diskon',
        ]);
        $this->assertSame(1, $filtered->total());
        $this->assertSame($publishedLaravel->id, $filtered->first()->id);

        $this->assertNotNull($service->findPublishedCourseBySlug('laravel-13-marketplace'));
        $this->assertNull($service->findPublishedCourseBySlug($draftCourse->slug));
    }

    public function test_public_catalog_service_only_returns_published_products_and_filters_bundles(): void
    {
        $category = Category::factory()->create(['slug' => 'produktivitas']);

        $bundle = Product::factory()->published()->bundle()->featured()->create([
            'category_id' => $category->id,
            'title' => 'Bundle Template Keuangan',
            'slug' => 'bundle-template-keuangan',
        ]);

        Product::factory()->published()->create([
            'category_id' => $category->id,
            'title' => 'Ebook Panduan Karir',
            'slug' => 'ebook-panduan-karir',
        ]);

        $pending = Product::factory()->create([
            'category_id' => $category->id,
            'slug' => 'pending-product',
            'status' => ListingStatus::PendingReview,
        ]);

        $service = app(PublicCatalogService::class);

        $bundles = $service->paginatePublishedProducts(['tipe' => 'bundle']);
        $this->assertSame(1, $bundles->total());
        $this->assertSame($bundle->id, $bundles->first()->id);

        $this->assertNotNull($service->findPublishedProductBySlug('ebook-panduan-karir'));
        $this->assertNull($service->findPublishedProductBySlug($pending->slug));
    }

    public function test_mentor_public_profile_only_exposes_approved_mentors_and_published_listings(): void
    {
        $approvedMentor = User::factory()->mentor()->create();
        $approvedProfile = MentorProfile::factory()->approved()->create([
            'user_id' => $approvedMentor->id,
            'slug' => 'mentor-terverifikasi',
        ]);

        $pendingMentor = User::factory()->mentor()->create();
        MentorProfile::factory()->create([
            'user_id' => $pendingMentor->id,
            'slug' => 'mentor-pending',
            'status' => MentorStatus::Pending,
        ]);

        Course::factory()->published()->create(['mentor_id' => $approvedMentor->id]);
        Course::factory()->create(['mentor_id' => $approvedMentor->id, 'status' => ListingStatus::Draft]);
        Product::factory()->published()->create(['mentor_id' => $approvedMentor->id]);

        $service = app(PublicCatalogService::class);

        $this->assertCount(1, $service->approvedMentors());
        $this->assertNull($service->findApprovedMentorBySlug('mentor-pending'));

        $found = $service->findApprovedMentorBySlug($approvedProfile->slug);
        $this->assertNotNull($found);
        $this->assertCount(1, $found->courses);
        $this->assertCount(1, $found->products);
    }

    public function test_homepage_and_cms_data_are_retrieved_from_database(): void
    {
        Banner::factory()->create(['placement' => 'hero', 'is_active' => true]);
        Banner::factory()->create(['placement' => 'hero', 'is_active' => false]);
        HomepageSection::factory()->create(['key' => 'featured_courses', 'is_visible' => true]);
        HomepageSection::factory()->create(['key' => 'hidden_section', 'is_visible' => false]);
        CmsPage::factory()->create(['slug' => 'tentang-kami', 'is_published' => true]);
        CmsPage::factory()->create(['slug' => 'draf-halaman', 'is_published' => false]);

        $service = app(PublicCatalogService::class);
        $homepage = $service->homepageData();

        $this->assertCount(1, $homepage['banners']);
        $this->assertTrue($homepage['sections']->has('featured_courses'));
        $this->assertFalse($homepage['sections']->has('hidden_section'));
        $this->assertNotNull($service->findPublishedCmsPage('tentang-kami'));
        $this->assertNull($service->findPublishedCmsPage('draf-halaman'));
    }
}
