<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_the_login_page(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }

    public function test_regular_users_are_redirected_to_student_dashboard(): void
    {
        $user = User::factory()->create(['role' => 'student']);
        $this->actingAs($user);

        $this->get(route('dashboard'))->assertRedirect(route('student.dashboard'));
    }

    public function test_admin_users_are_redirected_to_admin_dashboard(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        $this->get(route('dashboard'))->assertRedirect('http://'.config('app.admin_host').':8000/admin');
    }
}
