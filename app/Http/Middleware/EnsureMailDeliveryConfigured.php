<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureMailDeliveryConfigured
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! self::isAvailable()) {
            $message = 'تعذر إرسال البريد حالياً. يرجى المحاولة لاحقاً أو التواصل مع الإدارة.';

            if ($request->expectsJson()) {
                return response()->json(['message' => $message], 503);
            }

            return back()->withErrors(['email' => $message])->onlyInput('name', 'email');
        }

        return $next($request);
    }

    public static function isAvailable(): bool
    {
        $mailer = config('mail.default');
        $nonSending = ['log', 'array'];

        if ($mailer === 'array' && app()->runningUnitTests()) {
            return true;
        }

        if (in_array($mailer, $nonSending, true)) {
            return false;
        }

        return $mailer !== 'failover' || ! array_intersect($nonSending, config('mail.mailers.failover.mailers', []));
    }
}
