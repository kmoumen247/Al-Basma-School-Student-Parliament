<?php

use App\Http\Controllers\Admin\ActivityController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\ComplaintController;
use App\Http\Controllers\Admin\MemberController;
use App\Http\Controllers\Admin\SiteSettingController;
use App\Http\Controllers\EmailVerificationCheckController;
use App\Http\Controllers\EmailVerificationController;
use App\Http\Controllers\PublicPageController;
use App\Http\Controllers\StudentRegistrationController;
use App\Http\Middleware\EnsureMailDeliveryConfigured;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Http\Controllers\AuthenticatedSessionController;
use Laravel\Fortify\Http\Controllers\PasswordResetLinkController;

if (config('app.student_host') !== config('app.admin_host')) {
    Route::domain(config('app.student_host'))->get('/', fn () => redirect('/login'))->name('student.entry');
    Route::domain(config('app.admin_host'))->get('/', fn () => redirect('/admin/login'))->name('admin.entry');
}

Route::get('/', fn () => view('welcome'))->name('home');
Route::view('/welcome', 'welcome')->name('welcome');
Route::get('/parliament', [PublicPageController::class, 'home'])->name('parliament.home');
Route::get('/members', [PublicPageController::class, 'members'])->name('members');
Route::get('/activities', [PublicPageController::class, 'activities'])->name('activities');
Route::get('/activities/{activity}', [PublicPageController::class, 'activity'])->name('activities.show');
Route::get('/complaint', [PublicPageController::class, 'complaintForm'])->name('complaint.form');
Route::post('/complaint', [PublicPageController::class, 'storeComplaint'])->middleware('throttle:10,1')->name('complaint.store');

Route::middleware(['auth', 'verified', 'student', 'prevent-back-history'])->prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard', fn () => view('pages.student.dashboard'))->name('dashboard');
});

Route::post('/api/email/google-check', [EmailVerificationCheckController::class, 'google'])->middleware('throttle:30,1')->name('email.google-check');

Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])->middleware(['guest', 'throttle:6,1', EnsureMailDeliveryConfigured::class])->name('password.email');
Route::post('/register', [StudentRegistrationController::class, 'store'])->middleware(['guest', 'throttle:6,1', EnsureMailDeliveryConfigured::class])->name('register.store');

Route::get('/admin/login', function (Request $request) {
    if (strtolower($request->getHost()) !== config('app.admin_host')) {
        return redirect()->away(config('app.admin_url').'/admin/login');
    }

    return view('pages.auth.admin-login');
})->name('admin.login');
Route::post('/admin/login', [AuthenticatedSessionController::class, 'store'])
    ->middleware(['guest', 'throttle:login'])->name('admin.login.store');

Route::middleware(['auth', 'throttle:6,1'])->post('/email/verification-notification', [EmailVerificationController::class, 'send'])->name('verification.send');

Route::middleware(['admin', 'auth', 'verified', 'prevent-back-history'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::resource('members', MemberController::class)->except(['show']);
    Route::resource('activities', ActivityController::class)->except(['show']);
    Route::get('complaints', [ComplaintController::class, 'index'])->name('complaints.index');
    Route::get('complaints/{complaint}', [ComplaintController::class, 'show'])->name('complaints.show');
    Route::patch('complaints/{complaint}/status', [ComplaintController::class, 'updateStatus'])->name('complaints.status');
    Route::get('settings', [SiteSettingController::class, 'edit'])->name('settings.edit');
    Route::put('settings', [SiteSettingController::class, 'update'])->name('settings.update');
});

Route::middleware(['auth', 'verified', 'prevent-back-history'])->get('/dashboard', function (Request $request) {
    if ($request->user()?->isAdmin()) {
        return redirect()->away(config('app.admin_url').'/admin');
    }

    if ($request->user()?->isStudent()) {
        return redirect()->route('student.dashboard');
    }

    abort(403);
})->name('dashboard');

require __DIR__.'/settings.php';
