<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Patient;
use App\Models\Examination;

class PatientPortalController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Mengambil data pasien berdasarkan akun yang login
        $pasien = Patient::where('user_id', $user->id)->first();

        // Jika akun belum terhubung dengan data pasien
        if (!$pasien) {
            abort(404, 'Data pasien tidak ditemukan.');
        }

        // Mengambil riwayat pemeriksaan milik pasien tersebut
        $pemeriksaan = Examination::where('patient_id', $pasien->id)
            ->latest('tanggal_periksa')
            ->get();

        return view('patient-portal.index', compact(
            'pasien',
            'pemeriksaan'
        ));
    }
}