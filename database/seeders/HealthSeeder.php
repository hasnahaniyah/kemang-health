<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Patient;
use App\Models\Examination;
use Illuminate\Support\Facades\Hash;

class HealthSeeder extends Seeder
{
    public function run(): void
    {
        $dataPasien = [
            ['Andi Saputra', 'Laki-laki', '1995-05-10', 110, 'puasa', 6.2, 190],
            ['Siti Aminah', 'Perempuan', '1998-03-15', 125, 'puasa', 5.1, 210],
            ['Budi Santoso', 'Laki-laki', '1990-08-20', 145, 'puasa', 7.5, 240],
            ['Rina Amelia', 'Perempuan', '2000-01-12', 180, 'sewaktu', 4.8, 175],
            ['Dedi Kurniawan', 'Laki-laki', '1988-11-25', 210, 'sewaktu', 6.5, 205],
            ['Dewi Lestari', 'Perempuan', '1997-06-18', 95, 'puasa', 6.3, 185],
            ['Rizky Pratama', 'Laki-laki', '1994-09-09', 115, 'puasa', 5.8, 230],
            ['Maya Sari', 'Perempuan', '1999-12-02', 160, 'sewaktu', 5.5, 195],
            ['Agus Setiawan', 'Laki-laki', '1985-04-21', 130, 'puasa', 7.2, 250],
            ['Nina Kartika', 'Perempuan', '1996-07-30', 90, 'puasa', 4.9, 180],
        ];

        foreach ($dataPasien as $i => $data) {

            $user = User::create([
                'name' => $data[0],
                'email' => 'pasien' . ($i + 1) . '@kemang.test',
                'password' => Hash::make('password123'),
                'role' => 'pasien',
            ]);

            $patient = Patient::create([
                'user_id' => $user->id,
                'no_rm' => 'RM' . str_pad($i + 1, 3, '0', STR_PAD_LEFT),
                'nama_pasien' => $data[0],
                'jenis_kelamin' => $data[1],
                'tanggal_lahir' => $data[2],
                'no_hp' => '081234567890',
                'alamat' => 'Bekasi',
            ]);

            Examination::create([
                'patient_id' => $patient->id,
                'tanggal_periksa' => now()
                    ->subDays($i * 3)
                    ->toDateString(),
                'jenis_gula_darah' => $data[4],
                'gula_darah' => $data[3],
                'asam_urat' => $data[5],
                'kolesterol' => $data[6],
                'catatan' => 'Data dummy pengujian aplikasi',
            ]);
        }

        User::create([
            'name' => 'Administrator',
            'email' => 'admin@kemang.hasna',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);
    }
}