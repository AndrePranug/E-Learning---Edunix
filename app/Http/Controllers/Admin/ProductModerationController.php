<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ListingStatus;
use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Notifications\ListingModerationNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ProductModerationController extends Controller
{
    public function approve(Product $product): RedirectResponse
    {
        Gate::authorize('moderate', $product);

        $product->update([
            'status' => ListingStatus::Published,
            'rejection_reason' => null,
            'published_at' => $product->published_at ?? now(),
        ]);

        $product->mentor?->notify(new ListingModerationNotification('Produk Digital', $product->title, 'approved'));

        return back()->with('status', 'Produk digital berhasil disetujui dan diterbitkan.');
    }

    public function reject(Request $request, Product $product): RedirectResponse
    {
        Gate::authorize('moderate', $product);

        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'max:2000'],
        ]);

        $product->update([
            'status' => ListingStatus::Rejected,
            'rejection_reason' => $validated['rejection_reason'],
        ]);

        $product->mentor?->notify(new ListingModerationNotification(
            'Produk Digital',
            $product->title,
            'rejected',
            $validated['rejection_reason'],
        ));

        return back()->with('status', 'Produk digital ditolak.');
    }

    public function unpublish(Product $product): RedirectResponse
    {
        Gate::authorize('moderate', $product);

        $product->update([
            'status' => ListingStatus::Draft,
        ]);

        return back()->with('status', 'Produk digital diturunkan dari katalog publik.');
    }

    public function archive(Product $product): RedirectResponse
    {
        Gate::authorize('moderate', $product);

        $product->update([
            'status' => ListingStatus::Archived,
        ]);

        return back()->with('status', 'Produk digital berhasil diarsipkan.');
    }
}
