<?php
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'staf@ubhinus.ac.id'],
            [
                'name' => 'Staf Akademik',
                'password' => 'password123',
                'role' => 'admin',
                'nrp' => 'STAF-001',
                'prodi' => 'Informatika',
            ]
        );

        User::updateOrCreate(
            ['email' => 'mahasiswa@mhs.ubhinus.ac.id'],
            [
                'name' => "JOVAN NI'AM FAIRUZ ZAKY",
                'password' => 'password123',
                'role' => 'user',
                'nrp' => '251111015',
                'prodi' => 'Informatika',
            ]
        );

        $this->call([
            ProgramStudiSeeder::class,
            MahasiswaSeeder::class,
            AkademikSeeder::class,
        ]);
    }
}
