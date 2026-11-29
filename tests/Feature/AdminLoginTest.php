<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminLoginTest extends TestCase
{
    use RefreshDatabase;

    private const ADMIN = 'http://al-basma-student-parliament.admin:8000';

    private const STUDENT = 'http://al-basma-student-parliament.local:8000';

    public function test_welcome_links_to_admin_login(): void
    {
        $this->get('http://127.0.0.1:8000/')
            ->assertOk()
            ->assertSee(self::ADMIN.'/admin/login')
            ->assertSee('الدخول كمشرف');
    }

    public function test_admin_login_page_has_no_registration_link(): void
    {
        $this->get(self::ADMIN.'/admin/login')
            ->assertOk()
            ->assertSee('تسجيل دخول المشرفين')
            ->assertSee('مرحباً بك في لوحة إدارة البرلمان الطلابي')
            ->assertSee('إظهار')
            ->assertDontSee('إنشاء حساب')
            ->assertDontSee('/register');
    }

    public function test_admin_navigation_links_to_requested_pages(): void
    {
        $this->get(self::ADMIN.'/admin/login')
            ->assertOk()
            ->assertSee('href="'.self::ADMIN.'/welcome"', false);

        $this->get(self::ADMIN.'/welcome')->assertOk()->assertSee('الدخول كطالب');

        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)->get(self::ADMIN.'/admin')
            ->assertOk()
            ->assertSee('href="'.self::ADMIN.'/parliament"', false);
    }

    public function test_admin_can_login_access_dashboard_and_logout(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'password' => 'TestPassword!123']);

        $this->post(self::ADMIN.'/admin/login', ['email' => $admin->email, 'password' => 'TestPassword!123'])
            ->assertSessionHasNoErrors()
            ->assertRedirect(self::ADMIN.'/admin');
        $this->assertAuthenticatedAs($admin);
        $this->get(self::ADMIN.'/admin')->assertOk()->assertHeader('Cache-Control', 'max-age=0, must-revalidate, no-cache, no-store, private');
        $this->post(self::ADMIN.'/logout')->assertRedirect(self::ADMIN.'/admin/login');
        $this->assertGuest();
        $this->get(self::ADMIN.'/admin')->assertRedirect(self::ADMIN.'/admin/login');
    }

    public function test_student_and_invalid_credentials_cannot_login_as_admin(): void
    {
        $student = User::factory()->create(['role' => 'student', 'password' => 'TestPassword!123']);

        $this->from(self::ADMIN.'/admin/login')->post(self::ADMIN.'/admin/login', ['email' => $student->email, 'password' => 'TestPassword!123'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();

        $admin = User::factory()->create(['role' => 'admin', 'password' => 'TestPassword!123']);
        $this->from(self::ADMIN.'/admin/login')->post(self::ADMIN.'/admin/login', ['email' => $admin->email, 'password' => 'incorrect'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_student_cannot_access_admin_routes_and_guest_is_redirected(): void
    {
        $this->get(self::ADMIN.'/admin')->assertRedirect(self::ADMIN.'/admin/login');
        $student = User::factory()->create(['role' => 'student']);
        $this->actingAs($student)->get(self::ADMIN.'/admin')->assertForbidden();
        $this->actingAs($student)->get(self::ADMIN.'/admin/members/1/edit')->assertForbidden();
        $this->actingAs($student)->delete(self::ADMIN.'/admin/members/1')->assertForbidden();
    }

    public function test_student_with_two_factor_cannot_start_admin_authentication(): void
    {
        $student = User::factory()->withTwoFactor()->create(['role' => 'student', 'password' => 'TestPassword!123']);

        $this->from(self::ADMIN.'/admin/login')
            ->post(self::ADMIN.'/admin/login', ['email' => $student->email, 'password' => 'TestPassword!123'])
            ->assertSessionHasErrors('email')
            ->assertSessionMissing('login.id');

        $this->assertGuest();
    }

    public function test_registration_cannot_create_an_administrator(): void
    {
        $this->post(self::STUDENT.'/register', [
            'name' => 'Student', 'email' => 'student@example.test', 'password' => 'TestPassword!123',
            'password_confirmation' => 'TestPassword!123', 'role' => 'admin',
        ])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('users', ['email' => 'student@example.test', 'role' => 'student']);
    }

    public function test_configured_https_addresses_are_used_for_public_links_and_admin_redirect(): void
    {
        config(['app.admin_url' => 'https://admin.example.test', 'app.student_url' => 'https://student.example.test']);

        $this->get('http://127.0.0.1:8000/')
            ->assertOk()
            ->assertSee('https://admin.example.test/admin/login')
            ->assertSee('https://student.example.test/login');

        $this->get(self::ADMIN.'/admin')->assertRedirect('https://admin.example.test/admin/login');
    }

    public function test_student_cannot_use_admin_login_when_both_use_the_same_host(): void
    {
        config(['app.admin_host' => 'al-basma-student-parliament.local', 'app.admin_url' => self::STUDENT]);
        $student = User::factory()->create(['role' => 'student', 'password' => 'TestPassword!123']);

        $this->from(self::STUDENT.'/admin/login')->post(self::STUDENT.'/admin/login', [
            'email' => $student->email,
            'password' => 'TestPassword!123',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_admin_can_login_on_a_shared_public_host(): void
    {
        config(['app.admin_host' => 'al-basma-student-parliament.local', 'app.admin_url' => self::STUDENT]);
        $admin = User::factory()->create(['role' => 'admin', 'password' => 'TestPassword!123']);

        $this->post(self::STUDENT.'/admin/login', ['email' => $admin->email, 'password' => 'TestPassword!123'])
            ->assertSessionHasNoErrors()
            ->assertRedirect(self::STUDENT.'/admin');
        $this->get(self::STUDENT.'/admin')->assertOk();
    }

    public function test_student_registration_still_works_on_a_shared_public_host(): void
    {
        config(['app.admin_host' => 'al-basma-student-parliament.local', 'app.admin_url' => self::STUDENT]);

        $this->post(self::STUDENT.'/register', [
            'name' => 'Student', 'email' => 'shared@example.test', 'password' => 'TestPassword!123',
            'password_confirmation' => 'TestPassword!123', 'role' => 'admin',
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('users', ['email' => 'shared@example.test', 'role' => 'student']);
    }

    public function test_super_admin_command_rejects_weak_password_for_existing_account(): void
    {
        $student = User::factory()->create(['email' => 'existing@example.test', 'role' => 'student', 'password' => 'original-password']);

        $this->artisan('app:create-super-admin')
            ->expectsQuestion('اسم المشرف الرئيسي', 'Test Admin')
            ->expectsQuestion('البريد الإلكتروني للمشرف', $student->email)
            ->expectsQuestion('كلمة المرور (لن تظهر أثناء الكتابة)', 'weak')
            ->assertExitCode(1);

        $this->assertSame('student', $student->fresh()->role);
        $this->assertTrue(Hash::check('original-password', $student->fresh()->password));
    }

    public function test_super_admin_command_requires_confirmation_to_change_an_existing_account(): void
    {
        $student = User::factory()->create(['email' => 'existing@example.test', 'role' => 'student']);

        $this->artisan('app:create-super-admin')
            ->expectsQuestion('اسم المشرف الرئيسي', 'Test Admin')
            ->expectsQuestion('البريد الإلكتروني للمشرف', $student->email)
            ->expectsQuestion('كلمة المرور (لن تظهر أثناء الكتابة)', 'StrongPassword!123')
            ->expectsConfirmation('الحساب موجود. هل تريد تحديث بياناته ومنحه صلاحية المشرف الرئيسي؟', 'no')
            ->assertExitCode(1);

        $this->assertSame('student', $student->fresh()->role);
    }

    public function test_super_admin_command_creates_verified_admin(): void
    {
        $this->artisan('app:create-super-admin')
            ->expectsQuestion('اسم المشرف الرئيسي', 'Test Admin')
            ->expectsQuestion('البريد الإلكتروني للمشرف', 'new-admin@example.test')
            ->expectsQuestion('كلمة المرور (لن تظهر أثناء الكتابة)', 'StrongPassword!123')
            ->assertExitCode(0);

        $admin = User::where('email', 'new-admin@example.test')->firstOrFail();
        $this->assertSame('super_admin', $admin->role);
        $this->assertTrue($admin->hasVerifiedEmail());
    }
}
