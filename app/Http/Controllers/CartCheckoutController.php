<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartCheckoutController extends Controller
{
    public function __construct(private readonly CartService $cartService) {}

    /**
     * @return array<int, array<string, mixed>>
     */
    private function cartItemsForView(Request $request): array
    {
        $cart = $this->cartService->getOrCreateCart($request->user());
        $cart->load('items.purchasable');
        $items = [];

        foreach ($cart->items as $cartItem) {
            $purchasable = $cartItem->purchasable;
            if ($purchasable instanceof Course) {
                $purchasable->loadMissing('mentor.mentorProfile');
                $items[] = [
                    'id' => $cartItem->id,
                    'kind' => 'Kelas Online',
                    'title' => $purchasable->title,
                    'author' => $purchasable->mentor?->mentorProfile?->display_name ?? $purchasable->mentor?->name ?? 'Mentor',
                    'price' => $purchasable->effectivePrice(),
                    'original_price' => $purchasable->price,
                    'image' => $purchasable->thumbnail_path ?: 'images/course-dev.jpg',
                    'url' => route('courses.show', $purchasable->slug),
                ];
            } elseif ($purchasable instanceof Product) {
                $purchasable->loadMissing('mentor.mentorProfile');
                $items[] = [
                    'id' => $cartItem->id,
                    'kind' => 'Produk Digital',
                    'title' => $purchasable->title,
                    'author' => $purchasable->mentor?->mentorProfile?->display_name ?? $purchasable->mentor?->name ?? 'Mentor',
                    'price' => $purchasable->effectivePrice(),
                    'original_price' => $purchasable->price,
                    'image' => $purchasable->thumbnail_path ?: 'images/course-data.svg',
                    'url' => route('products.show', $purchasable->slug),
                ];
            }
        }

        return $items;
    }

    public function cart(Request $request): View
    {
        return view('pages.checkout.cart', [
            'items' => $this->cartItemsForView($request),
        ]);
    }

    public function checkout(Request $request): View
    {
        return view('pages.checkout.index', [
            'items' => $this->cartItemsForView($request),
        ]);
    }

    public function pending(): View
    {
        return view('pages.checkout.status', [
            'statusType' => 'pending',
            'title' => 'Menunggu Pembayaran',
            'badge' => 'Pending Payment',
            'tone' => 'warning',
            'message' => 'Pesanan Anda telah dibuat. Selesaikan pembayaran sesuai instruksi agar akses kelas dan produk digital langsung aktif.',
        ]);
    }

    public function success(): View
    {
        return view('pages.checkout.status', [
            'statusType' => 'success',
            'title' => 'Pembayaran Berhasil Dikonfirmasi',
            'badge' => 'Lunas',
            'tone' => 'success',
            'message' => 'Pembayaran Anda telah terkonfirmasi oleh server. Akses kelas dan produk digital otomatis dibuka di Dashboard Pembeli.',
        ]);
    }

    public function failed(): View
    {
        return view('pages.checkout.status', [
            'statusType' => 'failed',
            'title' => 'Pembayaran Gagal atau Kedaluwarsa',
            'badge' => 'Payment Failed',
            'tone' => 'error',
            'message' => 'Transaksi dibatalkan atau melewati batas waktu pembayaran. Silakan coba kembali dari keranjang Anda.',
        ]);
    }
}
