<?php
namespace Tests\Feature;

use App\Models\Mahasiswa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MahasiswaCrudTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    public function test_admin_can_create_mahasiswa_with_photo_upload(): void
    {
        Storage::fake('public');

        $pngContent = base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII='
        );

        $response = $this->actingAs($this->admin())->post('/mahasiswa', [
            'nim' => '231119999',
            'nama' => 'Rizky Pratama',
            'email' => 'rizky.pratama@student.stiki.ac.id',
            'program_studi' => 'Informatika',
            'angkatan' => 2023,
            'jenis_kelamin' => 'L',
            'no_hp' => '081234567890',
            'alamat' => 'Jl. Tidar No. 10, Malang',
            'status' => 'Aktif',
            'foto' => UploadedFile::fake()->createWithContent('pasfoto.png', $pngContent),
        ]);

        $response->assertRedirect('/mahasiswa');
        $this->assertDatabaseHas('mahasiswa', [
            'nim' => '231119999',
            'nama' => 'Rizky Pratama',
        ]);

        $mhs = Mahasiswa::where('nim', '231119999')->firstOrFail();
        $this->assertNotNull($mhs->foto);
        Storage::disk('public')->assertExists($mhs->foto);
    }

    public function test_admin_validation_rejects_duplicate_nim_and_invalid_email(): void
    {
        Mahasiswa::factory()->create(['nim' => '231110001']);

        $response = $this->actingAs($this->admin())->post('/mahasiswa', [
            'nim' => '231110001',
            'nama' => 'Duplikat',
            'email' => 'bukan-email',
            'program_studi' => 'Informatika',
            'angkatan' => 2023,
            'jenis_kelamin' => 'L',
            'status' => 'Aktif',
        ]);

        $response->assertSessionHasErrors(['nim', 'email']);
    }

    public function test_admin_can_update_and_delete_mahasiswa(): void
    {
        $admin = $this->admin();
        $mahasiswa = Mahasiswa::factory()->create([
            'nim' => '231110050',
            'nama' => 'Nama Lama',
        ]);

        $this->actingAs($admin)->put("/mahasiswa/{$mahasiswa->id}", [
            'nim' => '231110050',
            'nama' => 'Nama Baru',
            'email' => $mahasiswa->email,
            'program_studi' => 'Sistem Informasi',
            'angkatan' => 2024,
            'jenis_kelamin' => 'P',
            'status' => 'Cuti',
        ])->assertRedirect('/mahasiswa');

        $this->assertDatabaseHas('mahasiswa', [
            'id' => $mahasiswa->id,
            'nama' => 'Nama Baru',
            'status' => 'Cuti',
        ]);

        $this->actingAs($admin)->delete("/mahasiswa/{$mahasiswa->id}")
            ->assertRedirect('/mahasiswa');

        $this->assertDatabaseMissing('mahasiswa', ['id' => $mahasiswa->id]);
    }

    public function test_search_and_filter_on_mahasiswa_index(): void
    {
        Mahasiswa::factory()->create([
            'nim' => '231110111',
            'nama' => 'Zaky Ahmad',
            'program_studi' => 'Informatika',
            'status' => 'Aktif',
        ]);
        Mahasiswa::factory()->create([
            'nim' => '231110222',
            'nama' => 'Sari Indah',
            'program_studi' => 'Sistem Informasi',
            'status' => 'Lulus',
        ]);

        $this->actingAs($this->admin())
            ->get('/mahasiswa?search=Zaky&program_studi=Informatika&status=Aktif')
            ->assertOk()
            ->assertSee('Zaky Ahmad')
            ->assertDontSee('Sari Indah');
    }
}
