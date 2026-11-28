<?php

namespace App\Http\Controllers;

use App\Support\DemoBuyerData;
use Illuminate\View\View;

class BuyerDashboardController extends Controller
{
    public function overview(): View
    {
        return view('pages.buyer.overview', [
            'profile' => DemoBuyerData::profile(),
            'courses' => DemoBuyerData::enrolledCourses(),
            'products' => DemoBuyerData::purchasedProducts(),
            'quizzes' => DemoBuyerData::quizHistory(),
            'transactions' => DemoBuyerData::transactions(),
        ]);
    }

    public function courses(): View
    {
        return view('pages.buyer.courses', [
            'courses' => DemoBuyerData::enrolledCourses(),
        ]);
    }

    public function player(string $slug): View
    {
        $course = collect(DemoBuyerData::enrolledCourses())->firstWhere('slug', $slug);
        abort_if(! $course, 404);

        return view('pages.buyer.player', [
            'course' => $course,
        ]);
    }

    public function products(): View
    {
        return view('pages.buyer.products', [
            'products' => DemoBuyerData::purchasedProducts(),
        ]);
    }

    public function quizzes(): View
    {
        return view('pages.buyer.quizzes', [
            'quizzes' => DemoBuyerData::quizHistory(),
        ]);
    }

    public function transactions(): View
    {
        return view('pages.buyer.transactions', [
            'transactions' => DemoBuyerData::transactions(),
        ]);
    }

    public function profile(): View
    {
        return view('pages.buyer.profile', [
            'profile' => DemoBuyerData::profile(),
        ]);
    }
}
