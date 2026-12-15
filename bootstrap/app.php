<?php

use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'akses' => \App\Http\Middleware\CekHakAkses::class,
            'sesi.aktif' => \App\Http\Middleware\SesiAktif::class,
            'cekrole' => \App\Http\Middleware\CekRole::class,
            'pengemudi.auth' => \App\Http\Middleware\PengemudiAuth::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        // Belum login atau sesi habis
        $exceptions->render(function (AuthenticationException $e, Request $request) {
            if ($request->is('api/*')) {
                return response()->json(['message' => 'Sesi berakhir. Silakan login kembali.'], 401);
            }
        });

        // Error 403, 404, 405, 429
        $exceptions->render(function (HttpExceptionInterface $e, Request $request) {
            if (! $request->is('api/*')) {
                return;
            }

            $status = $e->getStatusCode();
            $pesan = [
                403 => 'Anda tidak memiliki akses untuk tindakan ini.',
                404 => 'Data tidak ditemukan.',
                405 => 'Metode permintaan tidak diizinkan.',
                429 => 'Terlalu banyak percobaan. Coba lagi nanti.',
            ][$status] ?? null;

            // Pertahankan pesan 403 buatan sendiri
            if ($status === 403 && ! in_array($e->getMessage(), ['', 'This action is unauthorized.'])) {
                $pesan = $e->getMessage();
            }

            if ($pesan) {
                return response()->json(['message' => $pesan], $status, $e->getHeaders());
            }
        });

        // Error server (berlaku saat APP_DEBUG=false)
        $exceptions->respond(function ($response) {
            if ($response->getStatusCode() === 500 && request()->is('api/*') && ! config('app.debug')) {
                return response()->json(['message' => 'Terjadi kesalahan pada server.'], 500);
            }

            return $response;
        });
    })->create();