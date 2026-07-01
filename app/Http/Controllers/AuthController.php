<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // ── Admin ─────────────────────────────────────────────

    public function showAdminLogin()
    {
        return view('auth.login-admin');
    }

    public function adminLogin(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt(array_merge($credentials, ['role' => 'ADMIN']))) {
            $request->session()->regenerate();
            return redirect('/admin/presensi');
        }

        return back()->with('error', 'Email atau password salah')->withInput();
    }

    // ── Siswa ─────────────────────────────────────────────

    public function showSiswaLogin()
    {
        return view('auth.login-siswa');
    }

    public function siswaLogin(Request $request)
    {
        $request->validate([
            'nis'      => 'required|string',
            'password' => 'required',
        ]);

        $user = \App\Models\User::where('nis', $request->nis)
                                ->where('role', 'SISWA')
                                ->first();

        if ($user && Hash::check($request->password, $user->password)) {
            Auth::login($user);
            $request->session()->regenerate();
            return redirect('/dashboard');
        }

        return back()->with('error', 'NIS atau password salah')->withInput();
    }

    // ── Shared ────────────────────────────────────────────

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login/siswa');
    }
}