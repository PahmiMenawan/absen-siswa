<?php

namespace App\Http\Controllers;

use App\Models\Presensi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PresensiController extends Controller
{
    private function saveImage($base64Image)
    {
        $image = str_replace('data:image/png;base64,', '', $base64Image);
        $image = str_replace(' ', '+', $image);

        $imageName = 'presensi/' . uniqid() . '.png';

        Storage::disk('public')->put($imageName, base64_decode($image));

        return $imageName;
    }
    public function index()
    {
        $today = now()->toDateString();

        $presensi = Presensi::where('user_id', auth()->id())
            ->where('tanggal', $today)
            ->first();

        return view('dashboard', compact('presensi'));
    }

    public function absenMasuk(Request $request)
    {
        $today = now()->toDateString();

        if (!$request->image) {
            return back()->with('error', 'Foto wajib diambil');
        }

        $imagePath = $this->saveImage($request->image);
        if (!$request->lat || !$request->lng) {
            return back()->with('error', 'Lokasi wajib diaktifkan');
        }
        $presensi = Presensi::updateOrCreate(
            [
                'user_id' => auth()->id(),
                'tanggal' => $today
            ],
            [
                'jam_masuk' => now()->toTimeString(),
                'foto_masuk' => $imagePath,
                'lat' => $request->lat,
                'lng' => $request->lng
            ]
        );

        return back()->with('success', 'Absen masuk berhasil');
    }

    public function absenPulang(Request $request)
    {
        $today = now()->toDateString();

        $presensi = Presensi::where('user_id', auth()->id())
            ->where('tanggal', $today)
            ->first();

        if (!$presensi || !$presensi->jam_masuk) {
            return back()->with('error', 'Harus absen masuk dulu');
        }

        if ($presensi->jam_pulang) {
            return back()->with('error', 'Sudah absen pulang');
        }

        if (!$request->image) {
            return back()->with('error', 'Foto wajib diambil');
        }

        $imagePath = $this->saveImage($request->image);

        $presensi->update([
            'jam_pulang' => now()->toTimeString(),
            'foto_pulang' => $imagePath,
        ]);

        return back()->with('success', 'Absen pulang berhasil');
    }
}
