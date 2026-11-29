<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\CmsPage;
use App\Models\HomepageSection;
use App\Models\Setting;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CmsController extends Controller
{
    public function __construct(private readonly AuditService $auditService) {}

    public function updateSettings(Request $request): RedirectResponse
    {
        $admin = $request->user();
        abort_if($admin === null || ! $admin->isAdmin(), 403);

        $validated = $request->validate([
            'settings' => ['required', 'array', 'min:1'],
            'settings.*' => ['nullable', 'string', 'max:2000'],
        ]);

        foreach ($validated['settings'] as $key => $value) {
            Setting::query()->updateOrCreate(
                ['key' => (string) $key],
                ['value' => $value, 'group' => 'site'],
            );
        }

        $this->auditService->log($admin, 'settings.updated', Setting::class, [
            'keys' => array_keys($validated['settings']),
        ]);

        return back()->with('status', 'Pengaturan situs berhasil disimpan.');
    }

    public function storePage(Request $request): RedirectResponse
    {
        $admin = $request->user();
        abort_if($admin === null || ! $admin->isAdmin(), 403);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:cms_pages,slug'],
            'content' => ['nullable', 'string'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'is_published' => ['sometimes', 'boolean'],
        ]);

        $page = CmsPage::query()->create([
            'title' => $validated['title'],
            'slug' => $validated['slug'] ?? Str::slug($validated['title']),
            'content' => $validated['content'] ?? null,
            'meta_title' => $validated['meta_title'] ?? null,
            'meta_description' => $validated['meta_description'] ?? null,
            'is_published' => (bool) ($validated['is_published'] ?? true),
        ]);

        $this->auditService->log($admin, 'cms_page.created', $page, ['slug' => $page->slug]);

        return back()->with('status', 'Halaman CMS berhasil dibuat.');
    }

    public function updateHomepageSection(Request $request, string $key): RedirectResponse
    {
        $admin = $request->user();
        abort_if($admin === null || ! $admin->isAdmin(), 403);

        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:500'],
            'is_visible' => ['required', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'payload' => ['nullable', 'array'],
        ]);

        $section = HomepageSection::query()->updateOrCreate(
            ['key' => $key],
            [
                'title' => $validated['title'] ?? null,
                'subtitle' => $validated['subtitle'] ?? null,
                'is_visible' => (bool) $validated['is_visible'],
                'sort_order' => $validated['sort_order'] ?? 0,
                'payload' => $validated['payload'] ?? [],
            ],
        );

        $this->auditService->log($admin, 'homepage_section.updated', $section, ['key' => $key]);

        return back()->with('status', 'Bagian beranda berhasil diperbarui.');
    }

    public function storeBanner(Request $request): RedirectResponse
    {
        $admin = $request->user();
        abort_if($admin === null || ! $admin->isAdmin(), 403);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:500'],
            'cta_label' => ['nullable', 'string', 'max:100'],
            'cta_url' => ['nullable', 'string', 'max:255'],
            'placement' => ['nullable', 'string', 'max:50'],
            'is_active' => ['sometimes', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $banner = Banner::query()->create([
            'title' => $validated['title'],
            'subtitle' => $validated['subtitle'] ?? null,
            'cta_label' => $validated['cta_label'] ?? null,
            'cta_url' => $validated['cta_url'] ?? null,
            'placement' => $validated['placement'] ?? 'hero',
            'is_active' => (bool) ($validated['is_active'] ?? true),
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        $this->auditService->log($admin, 'banner.created', $banner, ['title' => $banner->title]);

        return back()->with('status', 'Banner berhasil ditambahkan.');
    }
}
