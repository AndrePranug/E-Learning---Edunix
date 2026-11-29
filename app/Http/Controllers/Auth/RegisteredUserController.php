<?php

namespace App\Http\Controllers\Auth;

use App\Enums\MentorStatus;
use App\Enums\RoleName;
use App\Enums\UserStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\MentorProfile;
use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('pages.auth.register');
    }

    public function store(RegisterRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $user = DB::transaction(function () use ($validated): User {
            $user = User::query()->create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => $validated['password'],
                'status' => UserStatus::Active,
            ]);

            $user->assignRole(RoleName::Buyer);

            UserProfile::query()->create([
                'user_id' => $user->id,
            ]);

            if (($validated['role_intent'] ?? 'buyer') === 'mentor') {
                $user->assignRole(RoleName::Mentor);

                MentorProfile::query()->create([
                    'user_id' => $user->id,
                    'slug' => Str::slug($user->name).'-'.Str::lower(Str::random(6)),
                    'display_name' => $user->name,
                    'status' => MentorStatus::Pending,
                ]);
            }

            return $user;
        });

        event(new Registered($user));

        Auth::login($user);

        return redirect()->route('verification.notice');
    }
}
