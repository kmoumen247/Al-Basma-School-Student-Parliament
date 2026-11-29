<?php

namespace App\Http\Responses;

use Illuminate\Support\Facades\Auth;
use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;

class LoginResponse implements LoginResponseContract
{
    public function toResponse($request)
    {
        $user = $request->user();
        $host = strtolower($request->getHost());
        $adminHost = strtolower(config('app.admin_host'));

        if ($host === $adminHost && (config('app.admin_host') !== config('app.student_host') || $request->is('admin/login'))) {
            if (! $user?->isAdmin()) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->away(config('app.admin_url').'/admin/login')->withErrors([
                    'email' => 'هذا الحساب ليس مشرفاً ولا يمكنه الدخول إلى لوحة الإدارة.',
                ]);
            }

            return redirect()->away(config('app.admin_url').'/admin');
        }

        if ($user?->isAdmin()) {
            return redirect()->away(config('app.admin_url').'/admin');
        }

        if ($user?->isStudent()) {
            if (! $user->hasVerifiedEmail()) {
                return redirect()->route('verification.notice');
            }

            return redirect()->route('parliament.home');
        }

        return redirect()->route('home');
    }
}
