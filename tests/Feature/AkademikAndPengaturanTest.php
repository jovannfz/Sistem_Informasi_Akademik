<?php
namespace Tests\Feature;

use App\Models\Akademik;
use App\Models\Mahasiswa;
use App\Models\ProgramStudi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AkademikAndPengaturanTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    public function test_dashboard_displays_dynamic_statistics_and_latest_students(): void
    {
        $prodi = ProgramStudi::create([
            'kode_prodi' => 'IF',
            'nama_prodi' => 'Informatika',
            'jenjang' => 'S1',
            'fakultas' => 'Fakultas Teknologi dan Desain',
            'akreditasi' => 'Baik Sekali',
        ]);

        Mahasiswa::factory()->create(['status' => 'Aktif', 'program_studi_id' => $prodi->id]);
        Mahasiswa::factory()->create(['status' => 'Lulus', 'program_studi_id' => $prodi->id]);
        Mahasiswa::factory()->create(['status' => 'Cuti', 'program_studi_id' => $prodi->id]);

        $this->actingAs($this->admin())
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Dashboard')
            ->assertSee('Selamat datang di Sistem Informasi Mahasiswa UBHINUS.')
            ->assertSee('Total Mahasiswa')
            ->assertSee('Lihat Semua');
    }

    public function test_admin_can_crud_akademik_records(): void
    {
        $admin = $this->admin();
        $mahasiswa = Mahasiswa::factory()->create();

        $this->actingAs($admin)->post('/akademik', [
            'mahasiswa_id' => $mahasiswa->id,
            'semester' => 3,
            'tahun_akademik' => '2026/2027 Ganjil',
            'status_perkuliahan' => 'Aktif',
            'kode_mk' => 'IF301',
            'nama_mk' => 'Pemrograman Web I',
            'sks' => 3,
            'nilai_angka' => 88,
            'ip_semester' => 3.85,
            'catatan' => 'Sangat baik',
        ])->assertRedirect('/akademik');

        $this->assertDatabaseHas('akademik', [
            'mahasiswa_id' => $mahasiswa->id,
            'kode_mk' => 'IF301',
            'nilai_huruf' => 'A',
        ]);

        $akademik = Akademik::firstOrFail();

        $this->actingAs($admin)->put("/akademik/{$akademik->id}", [
            'mahasiswa_id' => $mahasiswa->id,
            'semester' => 3,
            'tahun_akademik' => '2026/2027 Ganjil',
            'status_perkuliahan' => 'Aktif',
            'kode_mk' => 'IF301',
            'nama_mk' => 'Pemrograman Web I',
            'sks' => 3,
            'nilai_angka' => 76,
            'ip_semester' => 3.50,
        ])->assertRedirect('/akademik');

        $this->assertDatabaseHas('akademik', [
            'id' => $akademik->id,
            'nilai_huruf' => 'B+',
        ]);

        $this->actingAs($admin)->delete("/akademik/{$akademik->id}")
            ->assertRedirect('/akademik');

        $this->assertDatabaseMissing('akademik', ['id' => $akademik->id]);
    }

    public function test_pengaturan_displays_student_profile_and_logout_without_edit_forms(): void
    {
        $user = User::factory()->create([
            'name' => "JOVAN NI'AM FAIRUZ ZAKY",
            'nrp' => '251111015',
            'email' => '251111015@mhs.ubhinus.ac.id',
            'role' => 'user',
        ]);

        $this->actingAs($user)
            ->get('/pengaturan')
            ->assertOk()
            ->assertSee("JOVAN NI'AM FAIRUZ ZAKY", false)
            ->assertSee('251111015')
            ->assertSee('251111015@mhs.ubhinus.ac.id')
            ->assertSee('Mahasiswa')
            ->assertSee('Keluar')
            ->assertDontSee('Ubah Password');
    }
}
