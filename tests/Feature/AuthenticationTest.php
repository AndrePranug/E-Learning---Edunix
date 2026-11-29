<?php

namespace Tests\Feature;

use App\Enums\MentorStatus;
use App\Enums\RoleName;
use App\Models\SocialAccount;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\URL;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;
use Mockery;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);
    }

    public function test_user_can_register_as_buyer_and_receives_verification_notification(): void
    {
        Notification::fake();

        $response = $this->post(route('register.store'), [
            'name' => 'Rina Kartika',
            'email' => 'rina@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'role_intent' => 'buyer',
            'terms' => '1',
        ]);

        $response->assertRedirect(route('verification.notice'));
        $this->assertAuthenticated();

        $user = User::query()->where('email', 'rina@example.com')->firstOrFail();
        $this->assertTrue($user->hasRole(RoleName::Buyer));
        $this->assertFalse($user->hasRole(RoleName::Mentor));
        $this->assertNotNull($user->userProfile);
        $this->assertNull($user->mentorProfile);

        Notification::assertSentTo($user, VerifyEmail::class);
    }

    public function test_user_can_register_with_mentor_intent_creating_pending_mentor_profile(): void
    {
        Notification::fake();

        $response = $this->post(route('register.store'), [
            'name' => 'Dimas Wijaya',
            'email' => 'dimas@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'role_intent' => 'mentor',
            'terms' => '1',
        ]);

        $response->assertRedirect(route('verification.notice'));

        $user = User::query()->where('email', 'dimas@example.com')->firstOrFail();
        $this->assertTrue($user->hasRole(RoleName::Buyer));
        $this->assertTrue($user->hasRole(RoleName::Mentor));
        $this->assertNotNull($user->mentorProfile);
        $this->assertSame(MentorStatus::Pending, $user->mentorProfile->status);
    }

    public function test_registration_requires_valid_fields_and_terms_acceptance(): void
    {
        $response = $this->from(route('register'))->post(route('register.store'), [
            'name' => '',
            'email' => 'invalid-email',
            'password' => 'short',
            'password_confirmation' => 'mismatch',
        ]);

        $response->assertRedirect(route('register'));
        $response->assertSessionHasErrors(['name', 'email', 'password', 'terms']);
        $this->assertGuest();
    }

    public function test_users_are_redirected_by_role_after_login(): void
    {
        $buyer = User::factory()->buyer()->create(['password' => Hash::make('secret123')]);
        $mentor = User::factory()->mentor()->create(['password' => Hash::make('secret123')]);
        $admin = User::factory()->admin()->create(['password' => Hash::make('secret123')]);

        $this->post(route('login.store'), ['email' => $buyer->email, 'password' => 'secret123'])
            ->assertRedirect(route('buyer.overview', absolute: false));
        $this->post(route('logout'))->assertRedirect(route('home'));

        $this->post(route('login.store'), ['email' => $mentor->email, 'password' => 'secret123'])
            ->assertRedirect(route('mentor.overview', absolute: false));
        $this->post(route('logout'))->assertRedirect(route('home'));

        $this->post(route('login.store'), ['email' => $admin->email, 'password' => 'secret123'])
            ->assertRedirect(route('admin.overview', absolute: false));
    }

    public function test_suspended_user_cannot_login(): void
    {
        $user = User::factory()->buyer()->suspended()->create([
            'password' => Hash::make('secret123'),
        ]);

        $response = $this->from(route('login'))->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'secret123',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_login_is_rate_limited_after_five_failed_attempts(): void
    {
        $user = User::factory()->buyer()->create([
            'password' => Hash::make('correct-password'),
        ]);

        for ($i = 0; $i < 5; $i++) {
            $this->post(route('login.store'), [
                'email' => $user->email,
                'password' => 'wrong-password',
            ])->assertSessionHasErrors('email');
        }

        $response = $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'correct-password',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_user_can_verify_email_with_valid_signed_url(): void
    {
        $user = User::factory()->buyer()->unverified()->create();

        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(60),
            ['id' => $user->id, 'hash' => sha1($user->getEmailForVerification())],
        );

        $response = $this->actingAs($user)->get($verificationUrl);

        $response->assertRedirect(route('buyer.overview', absolute: false).'?verified=1');
        $this->assertTrue($user->fresh()->hasVerifiedEmail());
    }

    public function test_user_can_request_and_complete_password_reset(): void
    {
        Notification::fake();

        $user = User::factory()->buyer()->create();

        $this->post(route('password.email'), ['email' => $user->email])
            ->assertSessionHas('status');

        Notification::assertSentTo($user, ResetPassword::class);

        $token = Password::createToken($user);

        $response = $this->post(route('password.store'), [
            'token' => $token,
            'email' => $user->email,
            'password' => 'NewPassword123!',
            'password_confirmation' => 'NewPassword123!',
        ]);

        $response->assertRedirect(route('login'));
        $this->assertTrue(Hash::check('NewPassword123!', $user->fresh()->password));
    }

    public function test_google_oauth_creates_new_buyer_account_and_logs_in(): void
    {
        $socialiteUser = Mockery::mock(SocialiteUser::class);
        $socialiteUser->shouldReceive('getId')->andReturn('google-123456');
        $socialiteUser->shouldReceive('getEmail')->andReturn('oauth.user@example.com');
        $socialiteUser->shouldReceive('getName')->andReturn('OAuth User');
        $socialiteUser->shouldReceive('getAvatar')->andReturn('https://example.com/avatar.png');
        $socialiteUser->user = ['email_verified' => true];

        Socialite::shouldReceive('driver->user')->once()->andReturn($socialiteUser);

        $response = $this->get(route('auth.google.callback'));

        $response->assertRedirect(route('buyer.overview', absolute: false));
        $this->assertAuthenticated();

        $user = User::query()->where('email', 'oauth.user@example.com')->firstOrFail();
        $this->assertTrue($user->hasRole(RoleName::Buyer));
        $this->assertTrue($user->hasVerifiedEmail());
        $this->assertNull($user->password);
        $this->assertDatabaseHas(SocialAccount::class, [
            'user_id' => $user->id,
            'provider' => 'google',
            'provider_id' => 'google-123456',
        ]);
    }

    public function test_google_oauth_blocks_insecure_linking_to_unverified_existing_account(): void
    {
        User::factory()->buyer()->unverified()->create([
            'email' => 'unverified@example.com',
        ]);

        $socialiteUser = Mockery::mock(SocialiteUser::class);
        $socialiteUser->shouldReceive('getId')->andReturn('google-999');
        $socialiteUser->shouldReceive('getEmail')->andReturn('unverified@example.com');
        $socialiteUser->shouldReceive('getName')->andReturn('Unverified User');
        $socialiteUser->shouldReceive('getAvatar')->andReturn(null);
        $socialiteUser->user = ['email_verified' => true];

        Socialite::shouldReceive('driver->user')->once()->andReturn($socialiteUser);

        $response = $this->get(route('auth.google.callback'));

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }
}
