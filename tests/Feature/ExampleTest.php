<?php

namespace Tests\Feature;

use App\Models\Examination;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_root_redirects_guest_to_login(): void
    {
        $this->get('/')->assertRedirect('/login');
    }

    public function test_login_page_can_be_opened(): void
    {
        $this->get('/login')->assertOk()->assertSee('Login');
    }

    public function test_guest_cannot_open_admin_dashboard(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_admin_can_open_dashboard(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get('/dashboard')
            ->assertOk();
    }

    public function test_dashboard_counts_values_at_reference_threshold_as_high(): void
    {
        $male = Patient::create([
            'no_rm' => 'RM100',
            'nama_pasien' => 'Pasien Laki-laki',
            'jenis_kelamin' => 'Laki-laki',
            'tanggal_lahir' => '1990-01-01',
            'no_hp' => '081234567890',
            'alamat' => 'Bekasi',
        ]);
        $female = Patient::create([
            'no_rm' => 'RM101',
            'nama_pasien' => 'Pasien Perempuan',
            'jenis_kelamin' => 'Perempuan',
            'tanggal_lahir' => '1990-01-01',
            'no_hp' => '081234567891',
            'alamat' => 'Bekasi',
        ]);

        Examination::create([
            'patient_id' => $male->id,
            'tanggal_periksa' => '2026-01-10',
            'jenis_gula_darah' => 'puasa',
            'gula_darah' => 120,
            'asam_urat' => 7,
            'kolesterol' => 200,
        ]);
        Examination::create([
            'patient_id' => $female->id,
            'tanggal_periksa' => '2026-01-11',
            'jenis_gula_darah' => 'sewaktu',
            'gula_darah' => 200,
            'asam_urat' => 6,
            'kolesterol' => 199,
        ]);

        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get('/dashboard')
            ->assertOk()
            ->assertViewHas('kolesterolTinggi', 1)
            ->assertViewHas('kolesterolNormal', 1)
            ->assertViewHas('asamUratTinggi', 2)
            ->assertViewHas('gulaTinggi', 2);
    }

    public function test_patient_cannot_open_admin_dashboard(): void
    {
        $patientUser = User::factory()->create(['role' => 'pasien']);

        $this->actingAs($patientUser)
            ->get('/dashboard')
            ->assertForbidden();
    }

    public function test_admin_cannot_open_patient_portal(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get('/portal-pasien')
            ->assertForbidden();
    }

    public function test_patient_only_sees_their_own_examinations(): void
    {
        $ownUser = User::factory()->create(['role' => 'pasien']);
        $ownPatient = Patient::create([
            'user_id' => $ownUser->id,
            'no_rm' => 'RM001',
            'nama_pasien' => 'Pasien Milik Sendiri',
            'jenis_kelamin' => 'Laki-laki',
            'tanggal_lahir' => '1990-01-01',
            'no_hp' => '081234567890',
            'alamat' => 'Alamat sendiril',
        ]);

        Examination::create([
            'patient_id' => $ownPatient->id,
            'tanggal_periksa' => '2026-01-10',
            'jenis_gula_darah' => 'puasa',
            'gula_darah' => 100,
            'asam_urat' => 5,
            'kolesterol' => 180,
        ]);

        $this->actingAs($ownUser)
            ->get('/portal-pasien')
            ->assertOk()
            ->assertSee('Pasien Milik Sendiri')
            ->assertSee('10-01-2026')
            ->assertDontSee('Pasien Orang Lain');
    }

    public function test_admin_can_add_patient(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->post('/patients', [
            'nama_pasien' => 'Pasien Baru',
            'email' => 'pasien.baru@example.test',
            'jenis_kelamin' => 'Perempuan',
            'tanggal_lahir' => '1995-05-10',
            'no_hp' => '081234567890',
            'alamat' => 'Bekasi',
        ])->assertRedirect('/patients');

        $this->assertDatabaseHas('patients', ['nama_pasien' => 'Pasien Baru']);
        $this->assertDatabaseHas('users', [
            'email' => 'pasien.baru@example.test',
            'role' => 'pasien',
        ]);
    }

    public function test_patient_total_counts_all_records_not_only_current_page(): void
    {
        foreach (range(1, 11) as $number) {
            Patient::create([
                'no_rm' => 'RM' . str_pad((string) $number, 3, '0', STR_PAD_LEFT),
                'nama_pasien' => 'Pasien ' . $number,
                'jenis_kelamin' => 'Laki-laki',
                'tanggal_lahir' => '1990-01-01',
                'no_hp' => '081234567890',
                'alamat' => 'Bekasi',
            ]);
        }

        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get('/patients');

        $response->assertOk()
            ->assertViewHas('totalPasien', 11)
            ->assertSee('Menampilkan 1-10 dari 11 data pasien.')
            ->assertSee('11');
    }

    public function test_user_can_change_password(): void
    {
        $user = User::factory()->create([
            'role' => 'pasien',
            'password' => Hash::make('passwordlama'),
        ]);

        $this->actingAs($user)->put('/password/change', [
            'password_lama' => 'passwordlama',
            'password_baru' => 'passwordbaru123',
            'password_baru_confirmation' => 'passwordbaru123',
        ])->assertRedirect();

        $this->assertTrue(Hash::check('passwordbaru123', $user->fresh()->password));
    }
}
