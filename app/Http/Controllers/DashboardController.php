<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Examination;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPasien = Patient::count();
        $totalPemeriksaan = Examination::count();

        $pemeriksaan = Examination::with('patient')
            ->latest('tanggal_periksa')
            ->get();

        $kolesterolTinggi = Examination::where('kolesterol', '>=', 200)->count();

        $kolesterolNormal = Examination::where('kolesterol', '<', 200)->count();

        $asamUratTinggi = $pemeriksaan->filter(function ($item) {
            $batas = $item->patient->jenis_kelamin == 'Perempuan' ? 6 : 7;
            return $item->asam_urat >= $batas;
        })->count();

        $gulaTinggi = $pemeriksaan->filter(function ($item) {
            $batas = $item->jenis_gula_darah == 'puasa' ? 120 : 200;
            return $item->gula_darah >= $batas;
        })->count();

        return view('dashboard', compact(
            'totalPasien',
            'totalPemeriksaan',
            'pemeriksaan',
            'kolesterolTinggi',
            'kolesterolNormal',
            'asamUratTinggi',
            'gulaTinggi'
        ));
    }
}
