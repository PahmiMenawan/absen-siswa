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
    public function masuk(Request $request)
    {
        $request->validate([
            'image'         => 'required|string',
            'tanggal_lahir' => 'required|date',
        ]);

        $user = auth()->user();

        $inputDate    = \Carbon\Carbon::parse($request->tanggal_lahir)->toDateString();
        $expectedDate = \Carbon\Carbon::parse($user->tanggal_lahir)->toDateString();

        if ($inputDate !== $expectedDate) {
            return back()->with('error', 'Tanggal lahir tidak sesuai.');
        }

        $existing = \App\Models\Presensi::where('user_id', $user->id)
            ->whereDate('tanggal', today())
            ->first();

        if ($existing && $existing->jam_masuk) {
            return back()->with('error', 'Kamu sudah absen hari ini.');
        }

        // Save photo
        $imageData = $request->input('image');
        $imageData = str_replace('data:image/jpeg;base64,', '', $imageData);
        $imageData = str_replace(' ', '+', $imageData);
        $filename  = 'foto_masuk/' . $user->id . '_' . now()->format('Ymd_His') . '.jpg';
        \Illuminate\Support\Facades\Storage::disk('public')->put($filename, base64_decode($imageData));

        \App\Models\Presensi::updateOrCreate(
            ['user_id' => $user->id, 'tanggal' => today()],
            ['jam_masuk' => now()->format('H:i:s'), 'foto_masuk' => $filename]
        );

        return back()->with('success', 'Absen masuk berhasil!');
    }
}
