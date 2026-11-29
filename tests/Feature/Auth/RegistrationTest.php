<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;
use Laravel\Fortify\Features;
use Symfony\Component\Mailer\Exception\TransportException;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->skipUnlessFortifyHas(Features::registration());
    }

    public function test_registration_screen_can_be_rendered(): void
    {
        $this->get(route('register'))->assertOk();
    }

    public function test_new_users_can_register(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'John Doe',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertSessionHasNoErrors()
            ->assertRedirect(route('student.dashboard', absolute: false));

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'test@example.com',
            'role' => 'student',
        ]);
    }

    public function test_failed_verification_email_does_not_leave_a_partial_account(): void
    {
        Notification::shouldReceive('send')->once()->andThrow(new TransportException('secret transport detail'));

        $this->from(route('register'))->post(route('register.store'), [
            'name' => 'Test Student',
            'email' => 'newstudent@example.test',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertRedirect(route('register'))
            ->assertSessionHasErrors(['email' => 'تعذر إرسال البريد حالياً. يرجى المحاولة لاحقاً.'])
            ->assertSessionHasInput('name', 'Test Student');

        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['email' => 'newstudent@example.test']);

        Notification::fake();
        $this->post(route('register.store'), [
            'name' => 'Test Student',
            'email' => 'newstudent@example.test',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('users', ['email' => 'newstudent@example.test', 'role' => 'student']);
    }

    public function test_student_can_register_and_verify_email(): void
    {
        Notification::fake();
        $this->post(route('register.store'), [
            'name' => 'Test Student',
            'email' => 'verify-student@example.test',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertSessionHasNoErrors();

        $user = User::where('email', 'verify-student@example.test')->firstOrFail();
        $this->assertAuthenticatedAs($user);
        $this->assertFalse($user->hasVerifiedEmail());
        Notification::assertSentTo($user, VerifyEmail::class);
        $this->get(route('student.dashboard'))->assertRedirect(route('verification.notice'));

        $verificationUrl = URL::temporarySignedRoute('verification.verify', now()->addMinutes(60), [
            'id' => $user->id,
            'hash' => sha1($user->email),
        ]);
        $this->get($verificationUrl)->assertRedirect();
        $this->assertTrue($user->fresh()->hasVerifiedEmail());
        $this->get(route('student.dashboard'))->assertOk();
    }

    public function test_existing_email_is_rejected_with_a_clear_message(): void
    {
        User::factory()->create(['email' => 'existing@example.test']);

        $this->post(route('register.store'), [
            'name' => 'Test Student',
            'email' => 'existing@example.test',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertSessionHasErrors(['email' => 'هذا البريد الإلكتروني مسجل مسبقاً. يمكنك تسجيل الدخول أو استعادة كلمة المرور.']);

        $this->assertGuest();
    }
}
