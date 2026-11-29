<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\Complaint;
use App\Models\ParliamentMember;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ParliamentTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_are_available(): void
    {
        $this->get('http://localhost/')->assertOk();
        $this->get('/members')->assertOk();
        $this->get('/activities')->assertOk();
        $this->get('/complaint')->assertOk();
    }

    public function test_admin_can_update_the_public_hero_title(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->put(config('app.admin_url').'/admin/settings', [
            'hero_title' => 'عنوان تجريبي للبرلمان',
            'school_name' => 'مدرسة اختبار',
            'contact_email' => 'school@example.test',
            'facebook_url' => 'https://example.test/school',
        ])->assertSessionHasNoErrors();

        $this->get(route('parliament.home'))->assertOk()->assertSee('عنوان تجريبي للبرلمان')
            ->assertSee('مدرسة اختبار')->assertSee('school@example.test')->assertSee('https://example.test/school');
    }

    public function test_public_navigation_links_to_the_parliament_about_section(): void
    {
        $this->get(route('parliament.home'))
            ->assertOk()
            ->assertSee('href="'.route('parliament.home').'#about"', false)
            ->assertSee('id="about"', false);
    }

    public function test_logged_in_student_can_find_and_use_logout_from_parliament(): void
    {
        $student = User::factory()->create(['role' => 'student']);

        $this->actingAs($student)->get(route('parliament.home'))
            ->assertOk()->assertSee('الملف الشخصي')->assertSee('تسجيل الخروج');
        $this->post(route('logout'))->assertRedirect();
        $this->assertGuest();
    }

    public function test_invalid_complaint_filter_date_is_rejected_without_server_error(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->getJson(config('app.admin_url').'/admin/complaints?date=invalid')
            ->assertUnprocessable()
            ->assertJsonValidationErrors('date');
    }

    public function test_admin_can_create_update_and_delete_a_member_with_an_image(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin']);
        $base = config('app.admin_url').'/admin/members';

        $this->actingAs($admin)->post($base, [
            'name' => 'عضو اختبار', 'grade' => 'الحادي عشر علمي', 'position' => 'عضو',
            'image' => UploadedFile::fake()->image('member.png'), 'is_featured' => '1',
        ])->assertSessionHasNoErrors()->assertRedirect($base);

        $member = ParliamentMember::where('name', 'عضو اختبار')->firstOrFail();
        $this->assertTrue(Storage::disk('public')->exists($member->image));
        $this->get(route('members'))->assertSee('عضو اختبار');
        $this->actingAs($admin)->put($base.'/'.$member->id, [
            'name' => 'عضو معدل', 'grade' => 'الصف العاشر', 'position' => 'نائب الرئيس',
        ])->assertSessionHasNoErrors()->assertRedirect($base);
        $this->get(route('members'))->assertSee('عضو معدل')->assertDontSee('عضو اختبار');
        $image = $member->image;
        $this->actingAs($admin)->delete($base.'/'.$member->id)->assertSessionHas('success');
        $this->assertDatabaseMissing('parliament_members', ['id' => $member->id]);
        $this->assertFalse(Storage::disk('public')->exists($image));
    }

    public function test_admin_can_manage_activity_and_drafts_remain_private(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin']);
        $base = config('app.admin_url').'/admin/activities';

        $this->actingAs($admin)->post($base, [
            'title' => 'نشاط اختباري', 'category' => 'مبادرات',
            'description' => 'تفاصيل كافية لنشاط اختباري في المدرسة.',
            'activity_date' => '2026-11-28', 'image' => UploadedFile::fake()->image('activity.png'),
            'is_published' => '1',
        ])->assertSessionHasNoErrors()->assertRedirect($base);

        $activity = Activity::where('title', 'نشاط اختباري')->firstOrFail();
        $this->assertTrue(Storage::disk('public')->exists($activity->image));
        $this->get(route('activities.show', $activity))->assertOk()->assertSee('نشاط اختباري');
        $this->actingAs($admin)->put($base.'/'.$activity->id, [
            'title' => 'مسودة اختبار', 'category' => 'أخبار',
            'description' => 'تفاصيل كافية لمنشور اختباري غير منشور.', 'activity_date' => '2026-11-28',
        ])->assertSessionHasNoErrors()->assertRedirect($base);
        $this->get(route('activities.show', $activity))->assertNotFound();
        $this->get(route('activities'))->assertDontSee('مسودة اختبار');
        $image = $activity->image;
        $this->actingAs($admin)->delete($base.'/'.$activity->id)->assertSessionHas('success');
        $this->assertDatabaseMissing('activities', ['id' => $activity->id]);
        $this->assertFalse(Storage::disk('public')->exists($image));
    }

    public function test_complaint_privacy_filtering_and_status_updates(): void
    {
        $this->post(route('complaint.store'), [
            'name' => 'اسم سري', 'grade' => 'الصف التاسع', 'type' => 'شكوى',
            'details' => 'تفاصيل خاصة برسالة اختبار مجهولة.', 'is_anonymous' => '1',
        ])->assertSessionHas('success');

        $complaint = Complaint::where('details', 'تفاصيل خاصة برسالة اختبار مجهولة.')->firstOrFail();
        $this->assertNull($complaint->name);
        $this->get(route('parliament.home'))->assertDontSee('تفاصيل خاصة برسالة اختبار مجهولة.');
        $admin = User::factory()->create(['role' => 'admin']);
        $url = config('app.admin_url').'/admin/complaints';
        $this->actingAs($admin)->get($url.'?type=شكوى&grade=الصف%20التاسع')
            ->assertOk()->assertSee('مجهول')->assertDontSee('اسم سري');
        $this->actingAs($admin)->get($url.'/'.$complaint->id)->assertOk()->assertSee($complaint->details);
        $this->actingAs($admin)->patch($url.'/'.$complaint->id.'/status', ['status' => 'تم الحل'])
            ->assertSessionHas('success');
        $this->assertDatabaseHas('complaints', ['id' => $complaint->id, 'status' => 'تم الحل']);
    }

    public function test_complaint_can_be_sent_without_name(): void
    {
        $this->post('/complaint', [
            'grade' => 'الصف التاسع',
            'type' => 'اقتراح',
            'details' => 'اقتراح تجريبي لاختبار النظام بدون اسم الطالب.',
        ])->assertSessionHas('success');

        $this->assertDatabaseHas('complaints', ['name' => null, 'is_anonymous' => false]);
    }

    public function test_anonymous_complaint_does_not_store_name(): void
    {
        $this->post('/complaint', [
            'name' => 'لا يتم حفظه',
            'grade' => 'الصف الثامن',
            'type' => 'شكوى',
            'details' => 'شكوى تجريبية مجهولة للاختبار فقط.',
            'is_anonymous' => '1',
        ])->assertSessionHas('success');

        $this->assertDatabaseHas('complaints', ['name' => null, 'is_anonymous' => true]);
    }

    public function test_students_cannot_open_admin_area(): void
    {
        $student = User::factory()->create(['role' => 'student']);
        $this->actingAs($student)->get('/admin')->assertForbidden();
    }

    public function test_admin_can_open_admin_area(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)->get('http://'.config('app.admin_host').':8000/admin')->assertOk();
    }

    public function test_super_admin_can_open_admin_area(): void
    {
        $superAdmin = User::factory()->create(['role' => 'super_admin']);
        $this->actingAs($superAdmin)->get('http://'.config('app.admin_host').':8000/admin')->assertOk();
        $this->actingAs($superAdmin)->get('http://'.config('app.admin_host').':8000/admin/settings')->assertOk();
    }

    public function test_admin_login_page_is_available(): void
    {
        $this->get('http://'.config('app.admin_host').':8000/admin/login')->assertOk();
        $this->get('/login')->assertOk();
    }

    public function test_super_admin_login_redirects_to_admin_dashboard(): void
    {
        $superAdmin = User::factory()->create([
            'role' => 'super_admin',
            'email' => 'super-admin@example.test',
            'password' => 'StrongPassword!123',
        ]);

        $this->post('/login', [
            'email' => $superAdmin->email,
            'password' => 'StrongPassword!123',
        ])->assertRedirect('http://'.config('app.admin_host').':8000/admin');
    }

    public function test_student_registration_always_creates_student_role(): void
    {
        $this->post('/register', [
            'name' => 'طالب اختبار الأدوار',
            'email' => 'student-role@example.test',
            'password' => 'StudentPass!2026',
            'password_confirmation' => 'StudentPass!2026',
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('users', [
            'email' => 'student-role@example.test',
            'role' => 'student',
        ]);
    }

    public function test_student_cannot_visit_admin_routes(): void
    {
        $student = User::factory()->create(['role' => 'student']);

        $this->actingAs($student)->get('/admin/members')->assertForbidden();
        $this->actingAs($student)->get('/admin/activities/create')->assertForbidden();
    }

    public function test_admin_cannot_visit_student_dashboard(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->get('/student/dashboard')->assertForbidden();
    }

    public function test_member_accepts_all_configured_grades(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $grades = [
            'الصف العاشر',
            'الصف التاسع',
            'الصف الثامن',
            'الصف السابع',
            'الحادي عشر علمي',
            'الحادي عشر أدبي',
            'التوجيهي علمي',
        ];

        foreach ($grades as $index => $grade) {
            $this->actingAs($admin)->post('http://'.config('app.admin_host').':8000/admin/members', [
                'name' => 'عضو تجريبي '.($index + 1),
                'grade' => $grade,
                'position' => 'عضو',
                'is_featured' => '1',
            ])->assertSessionHasNoErrors();
        }

        foreach ($grades as $grade) {
            $this->assertDatabaseHas('parliament_members', ['grade' => $grade]);
        }
    }

    public function test_admin_login_page_has_no_registration_link(): void
    {
        $this->get('http://'.config('app.admin_host').':8000/admin/login')
            ->assertOk()
            ->assertSee('تسجيل دخول المشرفين')
            ->assertSee('مرحباً بك في لوحة إدارة البرلمان الطلابي')
            ->assertDontSee('إنشاء حساب');
    }

    public function test_admin_login_accepts_only_admin_role(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'email' => 'admin-login@example.test',
            'password' => 'StrongPassword!2026',
        ]);

        $this->post('http://'.config('app.admin_host').':8000/login', [
            'email' => $admin->email,
            'password' => 'StrongPassword!2026',
        ])
            ->assertRedirect('http://al-basma-student-parliament.admin:8000/admin');

        $this->assertAuthenticated();
    }

    public function test_student_cannot_login_on_admin_host(): void
    {
        $student = User::factory()->create([
            'role' => 'student',
            'email' => 'student-admin@example.test',
            'password' => 'StrongPassword!2026',
        ]);

        $this->post('http://'.config('app.admin_host').':8000/login', [
            'email' => $student->email,
            'password' => 'StrongPassword!2026',
        ])
            ->assertRedirect();

        $this->assertGuest();
    }

    public function test_guest_is_redirected_to_admin_login_and_student_cannot_open_admin(): void
    {
        $this->get('http://'.config('app.admin_host').':8000/admin')
            ->assertRedirect('http://al-basma-student-parliament.admin:8000/admin/login');

        $student = User::factory()->create(['role' => 'student']);
        $this->actingAs($student)
            ->get('http://'.config('app.admin_host').':8000/admin')
            ->assertForbidden();
    }

    public function test_registration_cannot_be_used_on_admin_host(): void
    {
        $this->post('http://'.config('app.admin_host').':8000/register', [
            'name' => 'محاولة مشرف',
            'email' => 'not-admin@example.test',
            'password' => 'StudentPass!2026',
            'password_confirmation' => 'StudentPass!2026',
        ])
            ->assertSessionHasErrors('email');

        $this->assertDatabaseMissing('users', ['email' => 'not-admin@example.test']);
    }
}
