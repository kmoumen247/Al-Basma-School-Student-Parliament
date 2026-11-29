<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()) {
            return redirect()->away(config('app.admin_url').'/admin/login');
        }

        abort_unless($request->user()->isAdmin(), 403, 'هذه الصفحة مخصصة للمشرفين فقط.');

        if (strtolower($request->getHost()) !== config('app.admin_host')) {
            abort(403, 'لا يسمح بالوصول الإداري إلا من نطاق المشرفين.');
        }

        return $next($request);
    }
}
