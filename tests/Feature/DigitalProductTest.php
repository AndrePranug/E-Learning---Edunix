<?php

namespace Tests\Feature;

use App\Enums\ListingStatus;
use App\Enums\ProductType;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductFile;
use App\Models\User;
use App\Services\ProductDownloadService;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DigitalProductTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);
    }

    public function test_mentor_can_create_bundle_upload_private_files_and_submit_for_moderation(): void
    {
        Storage::fake('local');

        $mentor = User::factory()->mentor()->create();
        $otherMentor = User::factory()->mentor()->create();
        $admin = User::factory()->admin()->create();
        $category = Category::factory()->create();

        $this->actingAs($mentor)
            ->post(route('mentor.manage.products.store'), [
                'category_id' => $category->id,
                'title' => 'Bundle Kit UI & Keuangan',
                'product_type' => ProductType::Bundle->value,
                'price' => 199000,
                'discount_price' => 149000,
                'bundle_contents' => ['Template Excel', 'Panduan PDF'],
            ])
            ->assertRedirect();

        $product = Product::query()->where('title', 'Bundle Kit UI & Keuangan')->firstOrFail();
        $this->assertTrue($product->is_bundle);
        $this->assertSame(ListingStatus::Draft, $product->status);

        $this->actingAs($mentor)
            ->post(route('mentor.manage.products.files.store', $product), [
                'title' => 'File Utama Bundle',
                'file' => UploadedFile::fake()->create('bundle-kit.zip', 500, 'application/zip'),
                'is_preview' => false,
            ])
            ->assertRedirect();

        $this->actingAs($mentor)
            ->post(route('mentor.manage.products.files.store', $product), [
                'title' => 'Sampel Pratinjau PDF',
                'file' => UploadedFile::fake()->create('preview.pdf', 100, 'application/pdf'),
                'is_preview' => true,
            ])
            ->assertRedirect();

        $this->assertCount(2, $product->files);

        $this->actingAs($otherMentor)
            ->delete(route('mentor.manage.products.destroy', $product))
            ->assertForbidden();

        $this->actingAs($mentor)
            ->post(route('mentor.manage.products.submit', $product))
            ->assertRedirect();

        $this->assertSame(ListingStatus::PendingReview, $product->fresh()->status);

        $this->actingAs($mentor)
            ->post(route('admin.products.approve', $product))
            ->assertForbidden();

        $this->actingAs($admin)
            ->post(route('admin.products.approve', $product))
            ->assertRedirect();

        $this->assertSame(ListingStatus::Published, $product->fresh()->status);
    }

    public function test_download_authorization_enforces_entitlements_previews_and_download_limits(): void
    {
        Storage::fake('local');

        $buyer = User::factory()->buyer()->create();
        $stranger = User::factory()->buyer()->create();
        $product = Product::factory()->published()->create();

        Storage::disk('local')->put("product-files/{$product->id}/preview.pdf", 'preview-bytes');
        Storage::disk('local')->put("product-files/{$product->id}/full-pack.zip", 'private-bytes');

        $previewFile = ProductFile::factory()->create([
            'product_id' => $product->id,
            'file_path' => "product-files/{$product->id}/preview.pdf",
            'original_name' => 'preview.pdf',
            'is_preview' => true,
        ]);

        $privateFile = ProductFile::factory()->create([
            'product_id' => $product->id,
            'file_path' => "product-files/{$product->id}/full-pack.zip",
            'original_name' => 'full-pack.zip',
            'is_preview' => false,
        ]);

        $this->get(route('products.files.download', [$product, $previewFile]))
            ->assertOk()
            ->assertDownload('preview.pdf');

        $this->get(route('products.files.download', [$product, $privateFile]))
            ->assertForbidden();

        $this->actingAs($stranger)
            ->get(route('products.files.download', [$product, $privateFile]))
            ->assertForbidden();

        $downloadService = app(ProductDownloadService::class);
        $entitlement = $downloadService->grantEntitlement($buyer, $product, orderId: 202, downloadLimit: 1);

        $this->actingAs($buyer)
            ->get(route('products.files.download', [$product, $privateFile]))
            ->assertOk()
            ->assertDownload('full-pack.zip');

        $this->assertSame(1, $entitlement->fresh()->download_count);

        $this->actingAs($buyer)
            ->get(route('products.files.download', [$product, $privateFile]))
            ->assertForbidden();
    }
}
