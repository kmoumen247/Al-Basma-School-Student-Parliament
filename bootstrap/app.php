<?php

use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\PreventBackHistory;
use App\Http\Middleware\StudentMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'admin' => AdminMiddleware::class,
            'student' => StudentMiddleware::class,
            'prevent-back-history' => PreventBackHistory::class,
        ]);
        $middleware->redirectGuestsTo(fn (Request $request) => $request->is('admin', 'admin/*')
            ? config('app.admin_url').'/admin/login'
            : route('login'));
        $middleware->prependToPriorityList(SubstituteBindings::class, AdminMiddleware::class);
        $middleware->validateCsrfTokens(except: ['api/email/google-check']);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->dontReport([TransportExceptionInterface::class]);
        $exceptions->render(function (TransportExceptionInterface $exception, Request $request) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'تعذر إرسال البريد حالياً. يرجى المحاولة لاحقاً.'], 503);
            }

            return back()->withErrors(['email' => 'تعذر إرسال البريد حالياً. يرجى المحاولة لاحقاً.'])->onlyInput('name', 'email');
        });
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
