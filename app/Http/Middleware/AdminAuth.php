<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        $isAuthenticated = session('admin_authenticated', false);
        $expiresAt = session('admin_expires_at', 0);

        if (!$isAuthenticated || now()->timestamp > $expiresAt) {
            session()->forget(['admin_authenticated', 'admin_expires_at']);

            return redirect()->route('admin.login')
                ->withErrors(['password' => 'Sesi berakhir atau Anda belum login. Silakan masuk terlebih dahulu.']);
        }

        return $next($request);
    }
}