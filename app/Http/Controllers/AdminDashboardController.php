<?php

namespace App\Http\Controllers;

use App\Support\DemoAdminData;
use App\Support\DemoMarketplaceData;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function overview(): View
    {
        return view('pages.admin.overview', [
            'metrics' => DemoAdminData::metrics(),
            'moderationQueue' => DemoAdminData::moderationQueue(),
            'payoutRequests' => DemoAdminData::payoutRequests(),
            'orders' => DemoAdminData::orders(),
        ]);
    }

    public function users(): View
    {
        return view('pages.admin.users', [
            'users' => DemoAdminData::users(),
        ]);
    }

    public function moderation(): View
    {
        return view('pages.admin.moderation', [
            'items' => DemoAdminData::moderationQueue(),
        ]);
    }

    public function orders(): View
    {
        return view('pages.admin.orders', [
            'orders' => DemoAdminData::orders(),
        ]);
    }

    public function commissions(): View
    {
        return view('pages.admin.commissions', [
            'defaultRate' => 15,
            'overrides' => DemoAdminData::commissionOverrides(),
        ]);
    }

    public function payouts(): View
    {
        return view('pages.admin.payouts', [
            'payouts' => DemoAdminData::payoutRequests(),
        ]);
    }

    public function content(): View
    {
        return view('pages.admin.content', [
            'categories' => DemoMarketplaceData::categories(),
            'quizzes' => DemoMarketplaceData::freeQuizzes(),
            'articles' => DemoMarketplaceData::blogArticles(),
        ]);
    }

    public function auditLogs(): View
    {
        return view('pages.admin.audit-logs', [
            'logs' => DemoAdminData::auditLogs(),
        ]);
    }

    public function reports(): View
    {
        return view('pages.admin.reports', [
            'metrics' => DemoAdminData::metrics(),
            'orders' => DemoAdminData::orders(),
            'payouts' => DemoAdminData::payoutRequests(),
        ]);
    }
}
