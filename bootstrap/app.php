<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Symfony\Component\HttpKernel\Exception\HttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {

        $middleware->trustProxies(at: '*');

        $middleware->append(\App\Http\Middleware\SecurityHeaders::class);

        // Tamu yang membuka halaman admin diarahkan ke beranda, bukan ke form login,
        // supaya URL login rahasia tidak terbongkar.
        $middleware->redirectGuestsTo(fn () => url('/'));
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->render(function (HttpException $e, $request) {
        if ($e->getStatusCode() === 419) {
            if ($request->is('logout')) {
                return redirect(rtrim(url('/'), '/') . '/');
            }

            // Hanya kembali ke form login jika memang sedang submit form login.
            if ($request->routeIs('login.process')) {
                return redirect()->route('login')
                    ->with('login_error', 'Sesi kamu sudah berakhir, silakan login lagi.');
            }

            return redirect(rtrim(url('/'), '/') . '/');
        }
    });
    })->create();
