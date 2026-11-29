<?php

namespace App\Http\Controllers;

use Illuminate\Auth\Events\Registered;
use Illuminate\Contracts\Auth\StatefulGuard;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Laravel\Fortify\Contracts\CreatesNewUsers;
use Laravel\Fortify\Contracts\RegisterResponse;
use Laravel\Fortify\Fortify;

class StudentRegistrationController extends Controller
{
    public function store(Request $request, CreatesNewUsers $creator, StatefulGuard $guard): RegisterResponse
    {
        if (config('fortify.lowercase_usernames') && $request->has(Fortify::username())) {
            $request->merge([Fortify::username() => Str::lower($request->{Fortify::username()})]);
        }

        $user = DB::transaction(function () use ($creator, $request) {
            $user = $creator->create($request->all());
            event(new Registered($user));

            return $user;
        });

        $guard->login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return app(RegisterResponse::class);
    }
}
