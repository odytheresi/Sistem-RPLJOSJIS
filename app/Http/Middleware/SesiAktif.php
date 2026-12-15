<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

// NFR-01.2: sesi berakhir jika tidak ada request selama 15 menit
class SesiAktif
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if (! $user) {
            return $next($request);
        }

        $batasDetik = ((int) config('ev.timeout_menit', 2)) * 60;
        $token = $user->currentAccessToken();

        if ($token && isset($token->id)) {
            $key = 'sesi_terakhir_'.$token->id;
            $last = Cache::get($key);

            if ($last && (now()->timestamp - (int) $last) > $batasDetik) {
                $token->delete();
                Cache::forget($key);
                abort(401, 'Sesi berakhir karena tidak aktif.');
            }

            Cache::put($key, now()->timestamp, now()->addHours(1));

            return $next($request);
        }

        if ($request->hasSession()) {
            $key = 'sesi_terakhir_web_'.$user->getAuthIdentifier();
            $last = $request->session()->get($key);

            if ($last && (now()->timestamp - (int) $last) > $batasDetik) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                if ($request->expectsJson()) {
                    return response()->json([
                        'message' => 'Sesi berakhir karena tidak aktif.',
                    ], 401);
                }

                return redirect()->route('login', ['sesi' => 'berakhir']);
            }

            $request->session()->put($key, now()->timestamp);
        }

        return $next($request);
    }
}
