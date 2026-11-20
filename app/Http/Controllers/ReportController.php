<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Examination;
use App\Exports\ExaminationExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    private function getDataLaporan(Request $request)
    {
        $query = Examination::with('patient')
            ->orderBy('tanggal_periksa', 'desc');

        if ($request->tanggal_mulai) {
            $query->whereDate(
                'tanggal_periksa',
                '>=',
                $request->tanggal_mulai
            );
        }

        if ($request->tanggal_selesai) {
            $query->whereDate(
                'tanggal_periksa',
                '<=',
                $request->tanggal_selesai
            );
        }

        if ($request->nama_pasien) {
            $query->whereHas('patient', function ($q) use ($request) {
                $q->where(
                    'nama_pasien',
                    'like',
                    '%' . $request->nama_pasien . '%'
                );
            });
        }

        return $query->get();
    }

    public function index(Request $request)
    {
        $request->validate([
            'tanggal_mulai' => 'nullable|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'nama_pasien' => 'nullable|string|max:255',
        ]);

        $pemeriksaan = $this->getDataLaporan($request);

        $laporan = $pemeriksaan;
        $totalLaporan = $pemeriksaan->count();
        $totalPemeriksaan = $totalLaporan;

        $tanggalMulai = $request->tanggal_mulai;
        $tanggalSelesai = $request->tanggal_selesai;
        $namaPasien = $request->nama_pasien;

        return view('reports.index', compact(
            'pemeriksaan',
            'laporan',
            'totalLaporan',
            'totalPemeriksaan',
            'tanggalMulai',
            'tanggalSelesai',
            'namaPasien'
        ));
    }

    public function pdf(Request $request)
    {
        $request->validate([
            'tanggal_mulai' => 'nullable|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'nama_pasien' => 'nullable|string|max:255',
        ]);

        $pemeriksaan = $this->getDataLaporan($request);

        $tanggalMulai = $request->tanggal_mulai;
        $tanggalSelesai = $request->tanggal_selesai;
        $namaPasien = $request->nama_pasien;

        $pdf = Pdf::loadView('reports.pdf', compact(
            'pemeriksaan',
            'tanggalMulai',
            'tanggalSelesai',
            'namaPasien'
        ));

        return $pdf->download('laporan-pemeriksaan-kemang-health.pdf');
    }

    public function excel(Request $request)
    {
        $request->validate([
            'tanggal_mulai' => 'nullable|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'nama_pasien' => 'nullable|string|max:255',
        ]);

        return Excel::download(
            new ExaminationExport(
                $request->tanggal_mulai,
                $request->tanggal_selesai,
                $request->nama_pasien
            ),
            'laporan-pemeriksaan-kemang-health.xlsx'
        );
    }
}