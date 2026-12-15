<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

// NFR-01: sesi berakhir jika tidak ada request selama N menit (config/ev.php)
class SesiAktif
{
    public function handle(Request $request, Closure $next)
    {
        $batasDetik = (int) config('ev.timeout_menit', 2) * 60;
        $user  = $request->user();
        $token = $user?->currentAccessToken();

        // Jalur API (token Sanctum)
        if ($token && isset($token->id)) {
            $key  = 'sesi_terakhir_token_' . $token->id;
            $last = Cache::get($key);

            if ($last && (now()->timestamp - $last) > $batasDetik) {
                $token->delete();
                Cache::forget($key);
                abort(401, 'Sesi berakhir karena tidak aktif. Silakan login kembali.');
            }

            Cache::put($key, now()->timestamp, now()->addHours(8));
            return $next($request);
        }

        // Jalur web (session)
        if ($user && $request->hasSession()) {
            $last = $request->session()->get('sesi_terakhir');

            if ($last && (now()->timestamp - $last) > $batasDetik) {
                Auth::guard('web')->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                if ($request->expectsJson()) {
                    abort(401, 'Sesi berakhir karena tidak aktif. Silakan login kembali.');
                }

                return redirect('/login')
                    ->withErrors(['sesi' => 'Sesi berakhir karena tidak aktif. Silakan login kembali.']);
            }

            $request->session()->put('sesi_terakhir', now()->timestamp);
        }

        return $next($request);
    }
}