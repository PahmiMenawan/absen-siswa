<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Presensi;
use App\Exports\LaporanPresensiExport;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class LaporanController extends Controller
{
    /**
     * Tampilkan halaman laporan + hasil filter.
     */
    public function index(Request $request)
    {
        $data = $this->getFilteredData($request);

        return view('admin.laporan', [
            'data'      => $data,
            'filters'   => $request->only(['start_date', 'end_date', 'kelas', 'jurusan', 'status', 'siswa_id']),
            'siswaList' => User::where('role', 'SISWA')->orderBy('name')->get(),
        ]);
    }

    /**
     * Export laporan ke PDF (mengikuti filter yang sedang aktif).
     */
    public function exportPdf(Request $request)
    {
        $data = $this->getFilteredData($request);

        $pdf = Pdf::loadView('admin.laporan-pdf', [
            'data'    => $data,
            'periode' => $this->periodeLabel($request),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('laporan-presensi-' . now()->format('Y-m-d_His') . '.pdf');
    }

    /**
     * Export laporan ke Excel (mengikuti filter yang sedang aktif).
     */
    public function exportExcel(Request $request)
    {
        $data = $this->getFilteredData($request);

        return Excel::download(
            new LaporanPresensiExport($data),
            'laporan-presensi-' . now()->format('Y-m-d_His') . '.xlsx'
        );
    }

    /**
     * Ambil data presensi sesuai filter. Dipakai bersama oleh index(), exportPdf(), exportExcel()
     * supaya hasil yang dilihat admin = hasil yang diexport.
     */
    private function getFilteredData(Request $request)
    {
        $start = $request->filled('start_date')
            ? Carbon::parse($request->start_date)->startOfDay()
            : now()->startOfMonth();

        $end = $request->filled('end_date')
            ? Carbon::parse($request->end_date)->endOfDay()
            : now()->endOfMonth();

        $query = Presensi::with('user')
            ->whereBetween('tanggal', [$start->toDateString(), $end->toDateString()]);

        if ($request->filled('siswa_id')) {
            $query->where('user_id', $request->siswa_id);
        }

        $batas = config('presensi.batas_masuk', '07:30');

        $records = $query->orderBy('tanggal')->get()->map(function ($d) use ($batas) {
            if (!$d->jam_masuk) {
                $status = 'Alpa';
            } else {
                $batasWaktu = Carbon::parse($d->tanggal)->setTimeFromTimeString($batas);
                $status = Carbon::parse($d->jam_masuk)->gt($batasWaktu) ? 'Terlambat' : 'Hadir';
            }

            $d->status_label = $status;
            return $d;
        });

        if ($request->filled('status')) {
            $records = $records->filter(fn ($d) => $d->status_label === $request->status)->values();
        }

        return $records;
    }

    private function periodeLabel(Request $request)
    {
        $start = $request->filled('start_date') ? Carbon::parse($request->start_date) : now()->startOfMonth();
        $end   = $request->filled('end_date')   ? Carbon::parse($request->end_date)   : now()->endOfMonth();

        return $start->translatedFormat('d F Y') . ' – ' . $end->translatedFormat('d F Y');
    }
}