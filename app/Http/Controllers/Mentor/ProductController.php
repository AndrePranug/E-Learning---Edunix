<?php

namespace App\Http\Controllers\Mentor;

use App\Enums\ListingStatus;
use App\Enums\ProductType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Mentor\ProductFileRequest;
use App\Http\Requests\Mentor\ProductRequest;
use App\Models\Product;
use App\Models\ProductFile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function store(ProductRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $user = $request->user();
        abort_if($user === null, 401);

        $isBundle = (bool) ($validated['is_bundle'] ?? ($validated['product_type'] === ProductType::Bundle->value));

        Product::query()->create([
            'mentor_id' => $user->id,
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'slug' => $validated['slug'] ?? Str::slug($validated['title']).'-'.Str::lower(Str::random(5)),
            'short_description' => $validated['short_description'] ?? null,
            'description' => $validated['description'] ?? null,
            'product_type' => $validated['product_type'],
            'price' => $validated['price'],
            'discount_price' => $validated['discount_price'] ?? null,
            'is_bundle' => $isBundle,
            'bundle_contents' => $validated['bundle_contents'] ?? null,
            'status' => ListingStatus::Draft,
        ]);

        return back()->with('status', 'Draf produk digital berhasil dibuat.');
    }

    public function update(ProductRequest $request, Product $product): RedirectResponse
    {
        $validated = $request->validated();
        $isBundle = array_key_exists('is_bundle', $validated)
            ? (bool) $validated['is_bundle']
            : ($validated['product_type'] === ProductType::Bundle->value);

        $product->update([
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'slug' => $validated['slug'] ?? $product->slug,
            'short_description' => $validated['short_description'] ?? null,
            'description' => $validated['description'] ?? null,
            'product_type' => $validated['product_type'],
            'price' => $validated['price'],
            'discount_price' => $validated['discount_price'] ?? null,
            'is_bundle' => $isBundle,
            'bundle_contents' => $validated['bundle_contents'] ?? $product->bundle_contents,
        ]);

        return back()->with('status', 'Produk digital berhasil diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        Gate::authorize('delete', $product);

        $product->delete();

        return back()->with('status', 'Produk digital berhasil dihapus.');
    }

    public function submitForReview(Product $product): RedirectResponse
    {
        Gate::authorize('submitForReview', $product);

        $product->update([
            'status' => ListingStatus::PendingReview,
            'rejection_reason' => null,
        ]);

        return back()->with('status', 'Produk digital berhasil diajukan untuk ditinjau admin.');
    }

    public function storeFile(ProductFileRequest $request, Product $product): RedirectResponse
    {
        Gate::authorize('update', $product);

        $validated = $request->validated();
        $file = $request->file('file');
        $path = $file->store("product-files/{$product->id}", 'local');
        $nextOrder = $validated['sort_order'] ?? (($product->files()->max('sort_order') ?? 0) + 1);

        $product->files()->create([
            'title' => $validated['title'],
            'file_path' => $path,
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getClientMimeType(),
            'file_size' => $file->getSize(),
            'is_preview' => (bool) ($validated['is_preview'] ?? false),
            'sort_order' => $nextOrder,
        ]);

        return back()->with('status', 'File produk berhasil diunggah.');
    }

    public function destroyFile(Product $product, ProductFile $file): RedirectResponse
    {
        Gate::authorize('update', $product);
        abort_if($file->product_id !== $product->id, 404);

        Storage::disk('local')->delete($file->file_path);
        $file->delete();

        return back()->with('status', 'File produk berhasil dihapus.');
    }
}
