<?php

namespace App\Http\Controllers\Admin;

use App\Enums\RoleName;
use App\Enums\UserStatus;
use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use App\Services\AdminSystemService;
use App\Services\AuditService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserManagementController extends Controller
{
    public function __construct(
        private readonly AdminSystemService $adminService,
        private readonly AuditService $auditService,
    ) {}

    public function overview(): JsonResponse
    {
        return response()->json($this->adminService->overviewMetrics());
    }

    public function index(Request $request): JsonResponse
    {
        $users = $this->adminService->paginateUsers($request->only(['q', 'role', 'status']));

        return response()->json([
            'total' => $users->total(),
            'data' => $users->getCollection()->map(fn (User $user): array => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'status' => ($user->status ?? UserStatus::Active)->value,
                'roles' => $user->roles->pluck('name')->all(),
            ])->all(),
        ]);
    }

    public function syncRoles(Request $request, User $user): RedirectResponse
    {
        $admin = $request->user();
        abort_if($admin === null || ! $admin->isAdmin(), 403);

        $validated = $request->validate([
            'roles' => ['required', 'array', 'min:1'],
            'roles.*' => ['string', Rule::in(array_column(RoleName::cases(), 'value'))],
        ]);

        if ($user->id === $admin->id && ! in_array(RoleName::Admin->value, $validated['roles'], true)) {
            return back()->withErrors(['roles' => 'Anda tidak dapat mencabut role Admin dari akun sendiri.']);
        }

        $roleIds = [];
        foreach ($validated['roles'] as $roleName) {
            $roleEnum = RoleName::from($roleName);
            $role = Role::query()->firstOrCreate(
                ['name' => $roleEnum->value],
                ['label' => $roleEnum->label()],
            );
            $roleIds[] = $role->id;
        }

        $user->roles()->sync($roleIds);

        $this->auditService->log($admin, 'user.roles_updated', $user, [
            'roles' => $validated['roles'],
        ]);

        return back()->with('status', 'Role pengguna berhasil diperbarui.');
    }

    public function suspend(Request $request, User $user): RedirectResponse
    {
        $admin = $request->user();
        abort_if($admin === null || ! $admin->isAdmin(), 403);

        if ($user->id === $admin->id) {
            return back()->withErrors(['user' => 'Anda tidak dapat menangguhkan akun Anda sendiri.']);
        }

        $user->update(['status' => UserStatus::Suspended]);

        $this->auditService->log($admin, 'user.suspended', $user, [
            'email' => $user->email,
        ]);

        return back()->with('status', 'Akun pengguna ditangguhkan.');
    }

    public function activate(Request $request, User $user): RedirectResponse
    {
        $admin = $request->user();
        abort_if($admin === null || ! $admin->isAdmin(), 403);

        $user->update(['status' => UserStatus::Active]);

        $this->auditService->log($admin, 'user.activated', $user, [
            'email' => $user->email,
        ]);

        return back()->with('status', 'Akun pengguna diaktifkan kembali.');
    }
}
