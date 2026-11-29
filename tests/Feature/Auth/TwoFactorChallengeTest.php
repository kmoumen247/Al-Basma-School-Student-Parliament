<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Fortify\Features;
use Tests\TestCase;

class TwoFactorChallengeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->skipUnlessFortifyHas(Features::twoFactorAuthentication());
    }

    public function test_two_factor_challenge_redirects_to_login_when_not_authenticated(): void
    {
        $response = $this->get(route('two-factor.login'));

        $response->assertRedirect(route('login'));
    }

    public function test_two_factor_challenge_can_be_rendered(): void
    {
        Features::twoFactorAuthentication([
            'confirm' => true,
            'confirmPassword' => true,
        ]);

        $user = User::factory()->withTwoFactor()->create();

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('two-factor.login'));
    }

    public function test_student_is_redirected_to_parliament_after_two_factor_login(): void
    {
        $user = User::factory()->withTwoFactor()->create(['role' => 'student']);

        $this->post(route('login.store'), ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect(route('two-factor.login'));
        $this->post(route('two-factor.login'), ['recovery_code' => 'recovery-code-1'])
            ->assertRedirect(route('parliament.home'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_unverified_student_is_redirected_to_verification_after_two_factor_login(): void
    {
        $user = User::factory()->unverified()->withTwoFactor()->create(['role' => 'student']);

        $this->post(route('login.store'), ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect(route('two-factor.login'));
        $this->post(route('two-factor.login'), ['recovery_code' => 'recovery-code-1'])
            ->assertRedirect(route('verification.notice'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_admin_is_redirected_to_admin_after_two_factor_login(): void
    {
        $adminUrl = config('app.admin_url');
        $user = User::factory()->withTwoFactor()->create(['role' => 'admin']);

        $this->post($adminUrl.'/admin/login', ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect($adminUrl.'/two-factor-challenge');
        $this->post($adminUrl.'/two-factor-challenge', ['recovery_code' => 'recovery-code-1'])
            ->assertRedirect($adminUrl.'/admin');
        $this->assertAuthenticatedAs($user);
    }
}
