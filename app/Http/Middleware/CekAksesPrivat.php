<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Symfony\Component\HttpFoundation\Response;

class CekAksesPrivat
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->is('up')) {
            return $next($request);
        }

        // Cek apakah di URL ada ?kunci=fsti2026 atau sudah tersimpan di session / cookie
        if ($request->query('kunci') === 'fsti2026') {
            session(['akses_izinkan' => true]);
            Cookie::queue('fsti_akses', 'fsti2026', 60 * 24 * 7);
        }

        $hasAccess = session('akses_izinkan') || $request->cookie('fsti_akses') === 'fsti2026';

        if (!$hasAccess) {
            abort(403, 'Akses Ditolak: Link khusus undangan.');
        }

        return $next($request);
    }
}
