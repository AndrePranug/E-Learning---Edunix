<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

/**
 * UI-first authentication views controller.
 * Backend authentication, validation, and Google OAuth integration
 * will be connected in the backend phase.
 */
class AuthUiController extends Controller
{
    public function login(): View
    {
        return view('pages.auth.login');
    }

    public function register(): View
    {
        return view('pages.auth.register');
    }

    public function forgotPassword(): View
    {
        return view('pages.auth.forgot-password');
    }

    public function resetPassword(): View
    {
        return view('pages.auth.reset-password');
    }

    public function verifyEmail(): View
    {
        return view('pages.auth.verify-email');
    }
}
