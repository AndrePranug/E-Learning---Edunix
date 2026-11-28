<?php

namespace App\Http\Controllers;

use App\Support\DemoMarketplaceData;
use Illuminate\View\View;

/**
 * UI-first Cart & Checkout views controller.
 * No payment gateway or order persistence is executed in this phase.
 */
class CartCheckoutController extends Controller
{
    private function demoCartItems(): array
    {
        $courses = DemoMarketplaceData::courses();
        $products = DemoMarketplaceData::digitalProducts();

        return [
            [
                'id' => 'course-1',
                'kind' => 'Kelas Online',
                'title' => $courses[0]['title'],
                'author' => $courses[0]['mentor'],
                'price' => $courses[0]['discount_price'] ?? $courses[0]['price'],
                'original_price' => $courses[0]['price'],
                'image' => $courses[0]['image'],
                'url' => route('courses.show', $courses[0]['slug']),
            ],
            [
                'id' => 'product-1',
                'kind' => 'Produk Digital',
                'title' => $products[0]['title'],
                'author' => $products[0]['creator'],
                'price' => $products[0]['discount_price'] ?? $products[0]['price'],
                'original_price' => $products[0]['price'],
                'image' => $products[0]['image'],
                'url' => route('products.show', $products[0]['slug']),
            ],
        ];
    }

    public function cart(): View
    {
        return view('pages.checkout.cart', [
            'items' => $this->demoCartItems(),
        ]);
    }

    public function checkout(): View
    {
        return view('pages.checkout.index', [
            'items' => $this->demoCartItems(),
        ]);
    }

    public function pending(): View
    {
        return view('pages.checkout.status', [
            'statusType' => 'pending',
            'title' => 'Menunggu Pembayaran (UI Preview)',
            'badge' => 'Pending Payment',
            'tone' => 'warning',
            'message' => 'Halaman ini menampilkan status menunggu konfirmasi pembayaran. Pada fase backend, instruksi pembayaran berasal dari payment gateway terverifikasi.',
        ]);
    }

    public function success(): View
    {
        return view('pages.checkout.status', [
            'statusType' => 'success',
            'title' => 'Simulasi Halaman Pembayaran Berhasil (UI Preview)',
            'badge' => 'UI Preview — Belum Transaksi Nyata',
            'tone' => 'success',
            'message' => 'Pratinjau tampilan setelah pembayaran terkonfirmasi oleh server. Pada fase backend, akses kelas dan produk digital otomatis dibuka di Dashboard Pembeli.',
        ]);
    }

    public function failed(): View
    {
        return view('pages.checkout.status', [
            'statusType' => 'failed',
            'title' => 'Pembayaran Gagal atau Kedaluwarsa (UI Preview)',
            'badge' => 'Payment Failed',
            'tone' => 'error',
            'message' => 'Pratinjau tampilan ketika transaksi dibatalkan atau melewati batas waktu pembayaran.',
        ]);
    }
}
