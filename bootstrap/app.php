<?php

use App\Http\Middleware\RestrictVendorToPos;
use App\Models\User;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Auth;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->web(append: [
            RestrictVendorToPos::class,
        ]);

        $middleware->redirectGuestsTo(fn () => route('login'));

        $middleware->redirectUsersTo(function (): string {
            $user = Auth::user();

            if ($user instanceof User && $user->isAdmin()) {
                return route('filament.admin.pages.dashboard');
            }

            return route('pos.index');
        });
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
