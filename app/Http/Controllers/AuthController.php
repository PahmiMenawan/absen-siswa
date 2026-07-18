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
            return redirect('/admin/dashboard');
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

    // ── Siswa Registrasi ─────────────────────────────────────

    public function showSiswaRegister()
    {
        return view('auth.register-siswa');
    }

    public function siswaRegister(Request $request)
    {
        $validated = $request->validate([
            'name'          => 'required|string|min:3|max:255',
            'nis'           => 'required|regex:/^\d{3,}$/|unique:users,nis',
            'tanggal_lahir' => 'required|date|before:today',
            'no_ortu'       => 'required|regex:/^\d{10,}$/',
            'password'      => 'required|min:6|confirmed',
        ], [
            'name.required'      => 'Nama lengkap wajib diisi.',
            'name.min'           => 'Nama lengkap minimal 3 karakter.',
            'nis.required'       => 'NIS wajib diisi.',
            'nis.regex'          => 'NIS harus berupa angka, minimal 3 digit.',
            'nis.unique'         => 'NIS sudah terdaftar, silakan masuk.',
            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi.',
            'tanggal_lahir.before'   => 'Tanggal lahir tidak valid.',
            'no_ortu.required'   => 'Nomor telepon orang tua wajib diisi.',
            'no_ortu.regex'      => 'Nomor telepon tidak valid, minimal 10 digit.',
            'password.required'  => 'Password wajib diisi.',
            'password.min'       => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user = \App\Models\User::create([
            'name'                => $validated['name'],
            'nis'                 => $validated['nis'],
            'tanggal_lahir'       => $validated['tanggal_lahir'],
            'parent_phone_number' => $validated['no_ortu'],
            'password'            => Hash::make($validated['password']),
            'role'                => 'SISWA',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect('/dashboard')->with('success', 'Registrasi berhasil! Selamat datang, ' . $user->name . '.');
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
