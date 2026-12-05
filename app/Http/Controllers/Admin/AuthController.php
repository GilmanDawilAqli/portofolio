<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (session('admin_authenticated') && now()->timestamp <= session('admin_expires_at', 0)) {
            return redirect()->route('admin.projects.index');
        }

        return view('admin.auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $request->validate([
            'password' => 'required|string',
        ]);

        $adminPassword = env('ADMIN_PASSWORD');

        if (!empty($adminPassword) && hash_equals((string) $adminPassword, (string) $request->input('password'))) {
            $request->session()->regenerate();
            session([
                'admin_authenticated' => true,
                'admin_expires_at'    => now()->addHours(4)->timestamp,
            ]);

            return redirect()->route('admin.projects.index')
                ->with('success', 'Berhasil masuk ke dashboard admin.');
        }

        return back()->withErrors([
            'password' => 'Kata sandi yang Anda masukkan salah.',
        ]);
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget(['admin_authenticated', 'admin_expires_at']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')
            ->with('success', 'Anda telah keluar dari sesi admin.');
    }
}