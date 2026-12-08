<?php
namespace Database\Seeders;

use App\Models\ProgramStudi;
use Illuminate\Database\Seeder;

class ProgramStudiSeeder extends Seeder
{
    public function run(): void
    {
        $prodis = [
            [
                'kode_prodi' => 'IF',
                'nama_prodi' => 'Informatika',
                'jenjang' => 'S1',
                'fakultas' => 'Fakultas Teknologi dan Desain',
                'akreditasi' => 'Baik Sekali',
            ],
            [
                'kode_prodi' => 'SI',
                'nama_prodi' => 'Sistem Informasi',
                'jenjang' => 'S1',
                'fakultas' => 'Fakultas Teknologi dan Desain',
                'akreditasi' => 'Baik Sekali',
            ],
            [
                'kode_prodi' => 'DKV',
                'nama_prodi' => 'Desain Komunikasi Visual',
                'jenjang' => 'S1',
                'fakultas' => 'Fakultas Teknologi dan Desain',
                'akreditasi' => 'Baik Sekali',
            ],
            [
                'kode_prodi' => 'MI',
                'nama_prodi' => 'Manajemen Informatika',
                'jenjang' => 'D3',
                'fakultas' => 'Fakultas Teknologi dan Desain',
                'akreditasi' => 'B',
            ],
        ];

        foreach ($prodis as $prodi) {
            ProgramStudi::updateOrCreate(
                ['kode_prodi' => $prodi['kode_prodi']],
                $prodi
            );
        }
    }
}
