<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CorrectionRequest;

class AdminCorrectionRequestController extends Controller
{
    public function index()
    {
        $permintaan = CorrectionRequest::with(['patient', 'examination'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin-correction-requests.index', compact('permintaan'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,diproses,selesai,ditolak',
            'catatan_admin' => 'nullable|string|max:1000|required_if:status,ditolak',
        ], [
            'catatan_admin.required_if' => 'Catatan admin wajib diisi ketika permintaan ditolak.',
        ]);

        $permintaan = CorrectionRequest::findOrFail($id);

        $permintaan->update([
            'status' => $request->status,
            'catatan_admin' => $request->catatan_admin,
        ]);

        return redirect()->back()->with(
            'success',
            'Status permintaan koreksi berhasil diperbarui.'
        );
    }
}