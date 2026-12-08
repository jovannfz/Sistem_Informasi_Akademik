<?php
namespace Database\Seeders;

use App\Models\Mahasiswa;
use App\Models\ProgramStudi;
use Illuminate\Database\Seeder;

class MahasiswaSeeder extends Seeder
{
    public function run(): void
    {
        $prodiMap = ProgramStudi::pluck('id', 'nama_prodi');

        $mahasiswas = [
            ['nim' => '251111002', 'nama' => 'NIZAR ABDILLAH', 'jenis_kelamin' => 'L', 'prodi' => 'Informatika', 'angkatan' => 2025, 'status' => 'Aktif', 'tempat_lahir' => 'Malang', 'tanggal_lahir' => '2006-03-14'],
            ['nim' => '251111005', 'nama' => 'RIZKIA ZANUARIN NEGITAMA', 'jenis_kelamin' => 'P', 'prodi' => 'Informatika', 'angkatan' => 2025, 'status' => 'Aktif', 'tempat_lahir' => 'Surabaya', 'tanggal_lahir' => '2006-01-22'],
            ['nim' => '251111009', 'nama' => 'TYO DZAKY KAMALUDIN', 'jenis_kelamin' => 'L', 'prodi' => 'Informatika', 'angkatan' => 2024, 'status' => 'Aktif', 'tempat_lahir' => 'Blitar', 'tanggal_lahir' => '2005-07-09'],
            ['nim' => '251111010', 'nama' => 'GERALDY FAUZY SB', 'jenis_kelamin' => 'L', 'prodi' => 'Informatika', 'angkatan' => 2024, 'status' => 'Aktif', 'tempat_lahir' => 'Kediri', 'tanggal_lahir' => '2005-11-18'],
            ['nim' => '251111011', 'nama' => 'MUKHAMAD JIBRIL HIDAYATULLAH', 'jenis_kelamin' => 'L', 'prodi' => 'Informatika', 'angkatan' => 2025, 'status' => 'Aktif', 'tempat_lahir' => 'Pasuruan', 'tanggal_lahir' => '2006-05-02'],
            ['nim' => '251111013', 'nama' => 'DAFFA MUHAMMAD RAMADHAN', 'jenis_kelamin' => 'L', 'prodi' => 'Informatika', 'angkatan' => 2022, 'status' => 'Aktif', 'tempat_lahir' => 'Sidoarjo', 'tanggal_lahir' => '2003-10-25'],
            ['nim' => '251111014', 'nama' => 'MARCHEL YOHANNES SIHOMBING', 'jenis_kelamin' => 'L', 'prodi' => 'Informatika', 'angkatan' => 2025, 'status' => 'Aktif', 'tempat_lahir' => 'Medan', 'tanggal_lahir' => '2006-08-17'],
            ['nim' => '251111015', 'nama' => "JOVAN NI'AM FAIRUZ ZAKY", 'jenis_kelamin' => 'L', 'prodi' => 'Informatika', 'angkatan' => 2025, 'status' => 'Aktif', 'tempat_lahir' => 'Malang', 'tanggal_lahir' => '2006-04-12'],
            ['nim' => '251111016', 'nama' => 'DEVAN ALDO VOBISCUM', 'jenis_kelamin' => 'L', 'prodi' => 'Informatika', 'angkatan' => 2023, 'status' => 'Aktif', 'tempat_lahir' => 'Batu', 'tanggal_lahir' => '2004-09-30'],
            ['nim' => '251111020', 'nama' => 'KIRANA YASYA RAYYA RAHARJA', 'jenis_kelamin' => 'P', 'prodi' => 'Informatika', 'angkatan' => 2022, 'status' => 'Aktif', 'tempat_lahir' => 'Yogyakarta', 'tanggal_lahir' => '2003-12-05'],
            ['nim' => '251111021', 'nama' => 'BOBBY EKA ANGGA KUSUMA', 'jenis_kelamin' => 'L', 'prodi' => 'Informatika', 'angkatan' => 2025, 'status' => 'Aktif', 'tempat_lahir' => 'Tulungagung', 'tanggal_lahir' => '2006-06-19'],
        ];

        foreach ($mahasiswas as $item) {
            Mahasiswa::updateOrCreate(
                ['nim' => $item['nim']],
                [
                    'nama' => $item['nama'],
                    'tempat_lahir' => $item['tempat_lahir'],
                    'tanggal_lahir' => $item['tanggal_lahir'],
                    'email' => $item['nim'] . '@mhs.ubhinus.ac.id',
                    'program_studi_id' => $prodiMap[$item['prodi']] ?? null,
                    'program_studi' => $item['prodi'],
                    'angkatan' => $item['angkatan'],
                    'jenis_kelamin' => $item['jenis_kelamin'],
                    'no_hp' => '0812' . substr($item['nim'], -8),
                    'alamat' => 'Jl. Raya Tidar No. 100, Malang, Jawa Timur',
                    'status' => $item['status'],
                ]
            );
        }
    }
}
