<?php

namespace App\Exports;

use App\Models\Examination;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ExaminationExport implements FromCollection, WithHeadings, WithMapping
{
    protected $tanggalMulai;
    protected $tanggalSelesai;
    protected $namaPasien;

    public function __construct($tanggalMulai = null, $tanggalSelesai = null, $namaPasien = null)
    {
        $this->tanggalMulai = $tanggalMulai;
        $this->tanggalSelesai = $tanggalSelesai;
        $this->namaPasien = $namaPasien;
    }

    public function collection()
    {
        $query = Examination::with('patient')
            ->orderBy('tanggal_periksa', 'desc');

        if ($this->tanggalMulai) {
            $query->whereDate('tanggal_periksa', '>=', $this->tanggalMulai);
        }

        if ($this->tanggalSelesai) {
            $query->whereDate('tanggal_periksa', '<=', $this->tanggalSelesai);
        }

        if ($this->namaPasien) {
            $query->whereHas('patient', function ($q) {
                $q->where(
                    'nama_pasien',
                    'like',
                    '%' . $this->namaPasien . '%'
                );
            });
        }

        return $query->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Pasien',
            'Tanggal Pemeriksaan',
            'Jenis Gula Darah',
            'Gula Darah (mg/dL)',
            'Asam Urat (mg/dL)',
            'Kolesterol (mg/dL)',
            'Catatan'
        ];
    }

    public function map($pemeriksaan): array
    {
        return [
            $pemeriksaan->id,
            $pemeriksaan->patient->nama_pasien ?? '-',
            $pemeriksaan->tanggal_periksa,
            ucfirst($pemeriksaan->jenis_gula_darah),
            $pemeriksaan->gula_darah,
            $pemeriksaan->asam_urat,
            $pemeriksaan->kolesterol,
            $pemeriksaan->catatan ?? '-',
        ];
    }
}