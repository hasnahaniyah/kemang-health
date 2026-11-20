<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Examination;
use App\Models\Patient;

class ExaminationController extends Controller
{
    // Menampilkan seluruh pemeriksaan
    public function index(Request $request)
    {
        $query = Examination::with('patient')->latest('tanggal_periksa');

        if ($request->filled('search')) {
            $search = $request->string('search')->trim()->toString();
            $query->where(function ($builder) use ($search) {
                $builder->where('tanggal_periksa', 'like', "%{$search}%")
                    ->orWhereHas('patient', function ($patientQuery) use ($search) {
                        $patientQuery->where('nama_pasien', 'like', "%{$search}%")
                            ->orWhere('no_rm', 'like', "%{$search}%");
                    });
            });
        }

        $pemeriksaan = $query->paginate(10)->withQueryString();

        return view('examinations.index', compact('pemeriksaan'));
    }

    // Form tambah pemeriksaan
    public function create()
    {
        $pasien = Patient::all();

        return view('examinations.create', compact('pasien'));
    }

    // Menyimpan pemeriksaan baru
    public function store(Request $request)
    {
        $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'tanggal_periksa' => 'required|date|before_or_equal:today',
            'jenis_gula_darah' => 'required|in:puasa,sewaktu',
            'gula_darah' => 'required|numeric|min:0|max:1000',
            'asam_urat' => 'required|numeric|min:0|max:100',
            'kolesterol' => 'required|numeric|min:0|max:2000',
            'catatan' => 'nullable|string|max:1000',
        ]);

        Examination::create($request->all());

        return redirect()->route('examinations.index')
            ->with('success', 'Data pemeriksaan berhasil ditambahkan.');
    }

    public function show($id)
    {
        $pemeriksaan = Examination::with('patient')->findOrFail($id);

        return view('examinations.show', compact('pemeriksaan'));
    }

    // Form edit pemeriksaan
    public function edit($id)
    {
        $pemeriksaan = Examination::findOrFail($id);
        $pasien = Patient::all();

        return view('examinations.edit', compact(
            'pemeriksaan',
            'pasien'
        ));
    }

    // Memperbarui pemeriksaan
    public function update(Request $request, $id)
    {
        $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'tanggal_periksa' => 'required|date|before_or_equal:today',
            'jenis_gula_darah' => 'required|in:puasa,sewaktu',
            'gula_darah' => 'required|numeric|min:0|max:1000',
            'asam_urat' => 'required|numeric|min:0|max:100',
            'kolesterol' => 'required|numeric|min:0|max:2000',
            'catatan' => 'nullable|string|max:1000',
        ]);

        $pemeriksaan = Examination::findOrFail($id);

        $pemeriksaan->update($request->all());

        return redirect()->route('examinations.index')
            ->with('success', 'Data pemeriksaan berhasil diperbarui.');
    }

    // Menghapus pemeriksaan
    public function destroy($id)
    {
        $pemeriksaan = Examination::findOrFail($id);

        $pemeriksaan->delete();

        return redirect()->route('examinations.index')
            ->with('success', 'Data pemeriksaan berhasil dihapus.');
    }
}