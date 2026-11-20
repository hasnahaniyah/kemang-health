<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Patient;
use App\Models\Examination;
use App\Models\CorrectionRequest;

class CorrectionRequestController extends Controller
{
    // Menampilkan portal pasien
    public function portal()
    {
        $pasien = Patient::where('user_id', Auth::id())
            ->firstOrFail();

        $pemeriksaan = Examination::where('patient_id', $pasien->id)
            ->orderBy('tanggal_periksa', 'desc')
            ->get();

        $permintaanKoreksi = CorrectionRequest::with('examination')
            ->where('patient_id', $pasien->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('patient-portal.index', compact(
            'pasien',
            'pemeriksaan',
            'permintaanKoreksi'
        ));
    }

    // Mengirim permintaan koreksi
    public function store(Request $request)
    {
        $request->validate([
            'examination_id' => 'required|exists:examinations,id',
            'pesan' => 'required|string|min:10|max:1000',
        ], [
            'pesan.required' => 'Pesan koreksi harus diisi.',
            'pesan.min' => 'Pesan koreksi minimal 10 karakter.',
            'pesan.max' => 'Pesan koreksi maksimal 1000 karakter.',
        ]);

        $pasien = Patient::where('user_id', Auth::id())
            ->firstOrFail();

        $pemeriksaan = Examination::where('id', $request->examination_id)
            ->where('patient_id', $pasien->id)
            ->firstOrFail();

        $permintaanAktif = CorrectionRequest::where('patient_id', $pasien->id)
            ->where('examination_id', $pemeriksaan->id)
            ->whereIn('status', ['pending', 'diproses'])
            ->exists();

        if ($permintaanAktif) {
            return redirect()->back()->withErrors([
                'examination_id' => 'Masih ada permintaan koreksi aktif untuk pemeriksaan ini.',
            ]);
        }

        CorrectionRequest::create([
            'patient_id' => $pasien->id,
            'examination_id' => $pemeriksaan->id,
            'pesan' => $request->pesan,
            'status' => 'pending',
        ]);

        return redirect()->back()->with(
            'success',
            'Permintaan koreksi berhasil dikirim kepada admin.'
        );
    }
}