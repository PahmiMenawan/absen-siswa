<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function show()
    {
        return view('profil');
    }

    public function gantiPassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password'     => 'required|min:8',
        ]);

        $user = auth()->user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->with('pw_error', 'Password saat ini tidak sesuai.');
        }

        $user->update(['password' => Hash::make($request->new_password)]);

        return back()->with('pw_success', 'Password berhasil diperbarui.');
    }
}