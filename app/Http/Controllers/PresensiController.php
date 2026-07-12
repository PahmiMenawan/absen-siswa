<?php

namespace App\Http\Controllers;

use App\Jobs\SendAbsenNotification;
use App\Models\Presensi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PresensiController extends Controller
{
    public function index()
    {
        $today = now()->toDateString();

        $presensi = Presensi::where('user_id', auth()->id())
            ->where('tanggal', $today)
            ->first();

        return view('dashboard', compact('presensi'));
    }

    public function masuk(Request $request)
    {
        $request->validate([
            'image' => 'required|string',
        ]);

        $user = auth()->user();

        $existing = Presensi::where('user_id', $user->id)
            ->whereDate('tanggal', today())
            ->first();

        if ($existing && $existing->jam_masuk) {
            return back()->with('error', 'Kamu sudah absen hari ini.');
        }

        $imageData = $request->input('image');
        $imageData = preg_replace('#^data:image/\w+;base64,#', '', $imageData);
        $imageData = str_replace(' ', '+', $imageData);

        $filename = 'foto_masuk/' . $user->id . '_' . now()->format('Ymd_His') . '.png';
        Storage::disk('public')->put($filename, base64_decode($imageData));

        $jamMasuk = now()->format('H:i:s');

        Presensi::updateOrCreate(
            ['user_id' => $user->id, 'tanggal' => today()],
            ['jam_masuk' => $jamMasuk, 'foto_masuk' => $filename]
        );
        $cutoff = \Carbon\Carbon::createFromTimeString('07:15:00');
        $status = now()->greaterThan($cutoff) ? 'terlambat' : 'tepat waktu';

        SendAbsenNotification::dispatch($user->name, now()->format('H:i'), $user->parent_phone_number, $status);

        return back()->with('success', 'Absen masuk berhasil!');
    }
}
