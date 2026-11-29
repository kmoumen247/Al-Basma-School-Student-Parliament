<?php

namespace App\Http\Responses;

use Illuminate\Http\RedirectResponse;
use Laravel\Fortify\Contracts\LogoutResponse as LogoutResponseContract;

class LogoutResponse implements LogoutResponseContract
{
    public function toResponse($request): RedirectResponse
    {
        $host = strtolower($request->getHost());

        if ($host === strtolower(config('app.admin_host')) && config('app.admin_host') !== config('app.student_host')) {
            return redirect()->away(config('app.admin_url').'/admin/login');
        }

        if ($host === config('app.student_host')) {
            return redirect()->away(config('app.student_url').'/login');
        }

        return redirect()->away(config('app.url'));
    }
}
