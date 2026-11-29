<?php

namespace App\Http\Controllers\Auth;

use App\Enums\RoleName;
use App\Enums\UserStatus;
use App\Http\Controllers\Controller;
use App\Models\SocialAccount;
use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

class GoogleOAuthController extends Controller
{
    public function redirect(): RedirectResponse
    {
        return Socialite::driver('google')->redirect();
    }

    public function callback(Request $request): RedirectResponse
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (Throwable) {
            return redirect()->route('login')->withErrors([
                'email' => 'Autentikasi Google dibatalkan atau gagal divalidasi.',
            ]);
        }

        $email = $googleUser->getEmail();
        $rawUser = property_exists($googleUser, 'user') && is_array($googleUser->user) ? $googleUser->user : [];
        $isEmailVerified = ($rawUser['email_verified'] ?? $rawUser['verified_email'] ?? true) === true;

        if ($email === null || $email === '' || ! $isEmailVerified) {
            return redirect()->route('login')->withErrors([
                'email' => 'Akun Google harus memiliki alamat email yang terverifikasi.',
            ]);
        }

        $socialAccount = SocialAccount::query()
            ->where('provider', 'google')
            ->where('provider_id', (string) $googleUser->getId())
            ->first();

        if ($socialAccount !== null) {
            $user = $socialAccount->user;
        } else {
            $existingUser = User::query()->where('email', strtolower($email))->first();

            // Prevent insecure linking to an unverified password account.
            if ($existingUser !== null && ! $existingUser->hasVerifiedEmail()) {
                return redirect()->route('login')->withErrors([
                    'email' => 'Email ini sudah terdaftar dan belum terverifikasi. Silakan masuk dengan kata sandi lalu verifikasi email terlebih dahulu.',
                ]);
            }

            $user = DB::transaction(function () use ($existingUser, $googleUser, $email): User {
                $user = $existingUser ?? User::query()->create([
                    'name' => $googleUser->getName() ?: $googleUser->getNickname() ?: 'Pengguna Edunix',
                    'email' => strtolower($email),
                    'email_verified_at' => now(),
                    'password' => null,
                    'status' => UserStatus::Active,
                ]);

                if ($user->roles()->count() === 0) {
                    $user->assignRole(RoleName::Buyer);
                }

                UserProfile::query()->firstOrCreate(['user_id' => $user->id]);

                SocialAccount::query()->create([
                    'user_id' => $user->id,
                    'provider' => 'google',
                    'provider_id' => (string) $googleUser->getId(),
                    'provider_email' => strtolower($email),
                    'avatar_url' => $googleUser->getAvatar(),
                ]);

                return $user;
            });
        }

        if ($user->isSuspended()) {
            return redirect()->route('login')->withErrors([
                'email' => 'Akun Anda sedang dinonaktifkan. Silakan hubungi administrator.',
            ]);
        }

        Auth::login($user, remember: true);
        $request->session()->regenerate();

        if ($user->isAdmin()) {
            return redirect()->intended(route('admin.overview', absolute: false));
        }

        if ($user->isMentor()) {
            return redirect()->intended(route('mentor.overview', absolute: false));
        }

        return redirect()->intended(route('buyer.overview', absolute: false));
    }
}
