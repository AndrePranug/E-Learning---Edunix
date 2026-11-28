<?php

namespace App\Http\Controllers;

use App\Support\DemoMentorData;
use Illuminate\View\View;

class MentorDashboardController extends Controller
{
    public function overview(): View
    {
        return view('pages.mentor.overview', [
            'profile' => DemoMentorData::profile(),
            'balances' => DemoMentorData::balances(),
            'courses' => DemoMentorData::courses(),
            'learners' => DemoMentorData::learners(),
            'payouts' => DemoMentorData::payouts(),
        ]);
    }

    public function courses(): View
    {
        return view('pages.mentor.courses', [
            'courses' => DemoMentorData::courses(),
        ]);
    }

    public function courseBuilder(?string $slug = null): View
    {
        $course = $slug
            ? collect(DemoMentorData::courses())->firstWhere('slug', $slug)
            : null;

        return view('pages.mentor.course-builder', [
            'course' => $course,
        ]);
    }

    public function products(): View
    {
        return view('pages.mentor.products', [
            'products' => DemoMentorData::products(),
        ]);
    }

    public function learners(): View
    {
        return view('pages.mentor.learners', [
            'learners' => DemoMentorData::learners(),
            'courses' => DemoMentorData::courses(),
        ]);
    }

    public function earnings(): View
    {
        return view('pages.mentor.earnings', [
            'balances' => DemoMentorData::balances(),
            'ledger' => DemoMentorData::ledger(),
        ]);
    }

    public function payouts(): View
    {
        return view('pages.mentor.payouts', [
            'balances' => DemoMentorData::balances(),
            'payouts' => DemoMentorData::payouts(),
        ]);
    }

    public function profile(): View
    {
        return view('pages.mentor.profile', [
            'profile' => DemoMentorData::profile(),
        ]);
    }

    public function quizzes(): View
    {
        return view('pages.mentor.quizzes', [
            'courses' => DemoMentorData::courses(),
        ]);
    }
}
