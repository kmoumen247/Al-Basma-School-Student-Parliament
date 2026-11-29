<?php

namespace App\Http\Controllers;

use App\Http\Middleware\EnsureMailDeliveryConfigured;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class EmailVerificationController extends Controller
{
    public function send(Request $request): RedirectResponse
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        if ($user->hasVerifiedEmail()) {
            return redirect()->route('dashboard');
        }

        if (! EnsureMailDeliveryConfigured::isAvailable()) {
            return back()->with('mail_error', 'تعذر إرسال رابط التفعيل لأن خدمة البريد غير مهيأة للإرسال.');
        }

        try {
            $user->sendEmailVerificationNotification();
        } catch (\Throwable $exception) {
            Log::error('Email verification delivery failed', [
                'exception' => $exception::class,
            ]);

            return back()->with('mail_error', 'تعذر إرسال رابط التفعيل حالياً. يرجى المحاولة لاحقاً أو التواصل مع الإدارة.');
        }

        return back()->with('status', 'verification-link-sent');
    }
}
