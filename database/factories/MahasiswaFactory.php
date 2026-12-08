<?php
namespace Database\Factories;

use App\Models\Mahasiswa;
use App\Models\ProgramStudi;
use Illuminate\Database\Eloquent\Factories\Factory;

class MahasiswaFactory extends Factory
{
    public function definition(): array
    {
        $prodiName = $this->faker->randomElement(Mahasiswa::PROGRAM_STUDI_OPTIONS);
        $prodi = ProgramStudi::where('nama_prodi', $prodiName)->first();

        return [
            'nim' => $this->faker->unique()->numerify('25111####'),
            'nama' => $this->faker->name(),
            'tempat_lahir' => $this->faker->city(),
            'tanggal_lahir' => $this->faker->dateTimeBetween('-24 years', '-18 years')->format('Y-m-d'),
            'email' => $this->faker->unique()->safeEmail(),
            'program_studi_id' => $prodi?->id,
            'program_studi' => $prodiName,
            'angkatan' => $this->faker->numberBetween(2021, 2025),
            'jenis_kelamin' => $this->faker->randomElement(['L', 'P']),
            'no_hp' => '08' . $this->faker->numerify('##########'),
            'alamat' => $this->faker->address(),
            'status' => $this->faker->randomElement(['Aktif', 'Lulus', 'Cuti']),
            'foto' => null,
        ];
    }
}
