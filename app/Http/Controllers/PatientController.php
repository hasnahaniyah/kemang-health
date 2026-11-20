<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class PatientController extends Controller
{
    // Menampilkan data pasien
    public function index(Request $request)
    {
        $query = Patient::query();

        if ($request->filled('search')) {
            $search = $request->string('search')->trim()->toString();
            $query->where(function ($builder) use ($search) {
                $builder->where('nama_pasien', 'like', "%{$search}%")
                    ->orWhere('no_rm', 'like', "%{$search}%")
                    ->orWhere('no_hp', 'like', "%{$search}%");
            });
        }

        $totalPasien = Patient::count();
        $pasien = $query->latest()->paginate(10)->withQueryString();

        return view('patients.index', compact('pasien', 'totalPasien'));
    }

    public function show($id)
    {
        $patient = Patient::with(['examinations' => function ($query) {
            $query->latest('tanggal_periksa');
        }])->findOrFail($id);

        return view('patients.show', compact('patient'));
    }

    // Form tambah pasien
    public function create()
    {
        return view('patients.create');
    }

    // Menyimpan pasien baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_pasien' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'tanggal_lahir' => 'required|date|before_or_equal:today|after:1900-01-01',
            'no_hp' => 'required|string|max:20|regex:/^[0-9+() -]+$/',
            'alamat' => 'required|string|max:1000',
        ]);

        DB::transaction(function () use ($request) {
            $user = User::create([
                'name' => $request->nama_pasien,
                'email' => $request->email,
                'password' => Hash::make('password123'),
                'role' => 'pasien',
            ]);

            Patient::create([
                'user_id' => $user->id,
                'no_rm' => 'RM' . str_pad(
                    Patient::count() + 1, 3, '0', STR_PAD_LEFT
                ),
                'nama_pasien' => $request->nama_pasien,
                'jenis_kelamin' => $request->jenis_kelamin,
                'tanggal_lahir' => $request->tanggal_lahir,
                'no_hp' => $request->no_hp,
                'alamat' => $request->alamat,
            ]);
        });

        return redirect()->route('patients.index')
            ->with('success', 'Pasien berhasil ditambahkan.');
    }

    // Form edit pasien
    public function edit($id)
    {
        $patient = Patient::findOrFail($id);

        return view('patients.edit', compact('patient'));
    }

    // Memperbarui data pasien
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_pasien' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'tanggal_lahir' => 'required|date|before_or_equal:today|after:1900-01-01',
            'no_hp' => 'required|string|max:20|regex:/^[0-9+() -]+$/',
            'alamat' => 'required|string|max:1000',
        ]);

        $patient = Patient::findOrFail($id);

        DB::transaction(function () use ($request, $patient) {
            $patient->update([
                'nama_pasien' => $request->nama_pasien,
                'jenis_kelamin' => $request->jenis_kelamin,
                'tanggal_lahir' => $request->tanggal_lahir,
                'no_hp' => $request->no_hp,
                'alamat' => $request->alamat,
            ]);

            if ($patient->user_id) {
                User::where('id', $patient->user_id)->update([
                    'name' => $request->nama_pasien,
                ]);
            }
        });

        return redirect()->route('patients.index')
            ->with('success', 'Data pasien berhasil diperbarui.');
    }

    // Menghapus pasien
    public function destroy($id)
    {
        $patient = Patient::findOrFail($id);

        DB::transaction(function () use ($patient) {
            $patient->delete();

            if ($patient->user_id) {
                User::where('id', $patient->user_id)->delete();
            }
        });

        return redirect()->route('patients.index')
            ->with('success', 'Data pasien berhasil dihapus.');
    }
}