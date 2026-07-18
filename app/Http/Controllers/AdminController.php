<?php

namespace App\Http\Controllers;

use App\Models\Presensi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function dashboard()
    {
        $today = now()->toDateString();

        $totalSiswa = User::where('role', 'SISWA')->count();

        $presensiHariIni = Presensi::whereDate('tanggal', $today)->get();

        $batas = config('presensi.batas_masuk', '07:30');
        $terlambatHariIni = $presensiHariIni->filter(function ($d) use ($today, $batas) {
            if (!$d->jam_masuk) return false;
            $batasWaktu = \Carbon\Carbon::parse($today)->setTimeFromTimeString($batas);
            return \Carbon\Carbon::parse($d->jam_masuk)->gt($batasWaktu);
        })->count();

        $hadirHariIni = $presensiHariIni->whereNotNull('jam_masuk')->count() - $terlambatHariIni;
        $belumAbsenHariIni = $totalSiswa - $presensiHariIni->whereNotNull('jam_masuk')->count();

        $persentaseKehadiran = $totalSiswa > 0
            ? round(($presensiHariIni->whereNotNull('jam_masuk')->count() / $totalSiswa) * 100)
            : 0;

        $presensiTerbaru = Presensi::with('user')
            ->whereNotNull('jam_masuk')
            ->orderByDesc('jam_masuk')
            ->limit(8)
            ->get();

        return view('admin.dashboard', compact(
            'totalSiswa',
            'hadirHariIni',
            'terlambatHariIni',
            'belumAbsenHariIni',
            'persentaseKehadiran',
            'presensiTerbaru'
        ));
    }
    // ── Presensi ───────────────────────────────────────────
    public function presensiIndex()
    {
        $data = Presensi::with('user')->latest()->get();
        return view('admin.presensi', compact('data'));
    }

    // ── Siswa / User management ────────────────────────────

    public function siswaIndex()
    {
        $siswa = User::where('role', 'SISWA')->orderBy('name')->get();
        $admin = User::where('role', 'ADMIN')->orderBy('name')->get();
        return view('admin.siswa', compact('siswa', 'admin'));
    }

    public function siswaStore(Request $request)
    {
        $request->validate([
            'role'          => 'required|in:SISWA,ADMIN',
            'name'          => 'required|string|max:255',
            'password'      => 'required|string|min:8',
            'nis'           => 'required_if:role,SISWA|nullable|string|max:20|unique:users,nis',
            'tanggal_lahir' => 'required_if:role,SISWA|nullable|date',
            'email'         => 'required_if:role,ADMIN|nullable|email|unique:users,email',
            'no_ortu'      => 'required|string|min:8',
        ]);

        User::create([
            'role'          => $request->role,
            'name'          => $request->name,
            'password'      => Hash::make($request->password),
            'nis'           => $request->role === 'SISWA' ? $request->nis           : null,
            'tanggal_lahir' => $request->role === 'SISWA' ? $request->tanggal_lahir : null,
            'email'         => $request->role === 'ADMIN' ? $request->email         : null,
            'parent_phone_number' => $request->no_ortu
        ]);

        return redirect('/admin/siswa')->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function siswaEdit(User $user)
    {
        return view('admin.siswa-edit', compact('user'));
    }

    public function siswaUpdate(Request $request, User $user)
    {
        $request->validate([
            'name'          => 'required|string|max:255',
            'nis'           => ['nullable', 'string', 'max:20', Rule::unique('users', 'nis')->ignore($user->id)],
            'tanggal_lahir' => 'nullable|date',
            'email'         => ['nullable', 'email', Rule::unique('users', 'email')->ignore($user->id)],
            'password'      => 'nullable|string|min:8',
            'no_ortu'      => 'nullable|string|min:8',
        ]);

        $data = [
            'name'          => $request->name,
            'nis'           => $user->role === 'SISWA' ? $request->nis           : null,
            'tanggal_lahir' => $user->role === 'SISWA' ? $request->tanggal_lahir : null,
            'email'         => $user->role === 'ADMIN' ? $request->email         : null,
            'parent_phone_number' => $request->no_ortu
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect('/admin/siswa')->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function siswaDestroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return redirect('/admin/siswa')->with('error', 'Tidak bisa menghapus akun sendiri.');
        }

        $user->delete();

        return redirect('/admin/siswa')->with('success', 'Pengguna berhasil dihapus.');
    }
}
