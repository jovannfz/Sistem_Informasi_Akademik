<?php
namespace Database\Seeders;

use App\Models\Akademik;
use App\Models\Mahasiswa;
use Illuminate\Database\Seeder;

class AkademikSeeder extends Seeder
{
    public function run(): void
    {
        $courses = [
            ['kode_mk' => 'IF301', 'nama_mk' => 'Pemrograman Web I', 'sks' => 3],
            ['kode_mk' => 'IF302', 'nama_mk' => 'Basis Data Lanjut', 'sks' => 3],
            ['kode_mk' => 'IF303', 'nama_mk' => 'Struktur Data & Algoritma', 'sks' => 4],
            ['kode_mk' => 'IF304', 'nama_mk' => 'Rekayasa Perangkat Lunak', 'sks' => 3],
            ['kode_mk' => 'IF305', 'nama_mk' => 'Jaringan Komputer', 'sks' => 3],
        ];

        $mahasiswas = Mahasiswa::all();

        foreach ($mahasiswas as $index => $mahasiswa) {
            $baseIp = 3.10 + (($index % 8) * 0.11);

            $semesters = [
                [
                    'semester' => 1,
                    'tahun_akademik' => '2025/2026 Ganjil',
                    'sks' => 20,
                    'ip_semester' => min(round($baseIp - 0.10, 2), 4.00),
                ],
                [
                    'semester' => 2,
                    'tahun_akademik' => '2025/2026 Genap',
                    'sks' => 20,
                    'ip_semester' => min(round($baseIp - 0.05, 2), 4.00),
                ],
            ];

            foreach ($semesters as $sem) {
                Akademik::updateOrCreate(
                    [
                        'mahasiswa_id' => $mahasiswa->id,
                        'semester' => $sem['semester'],
                        'tahun_akademik' => $sem['tahun_akademik'],
                    ],
                    [
                        'status_perkuliahan' => $mahasiswa->status,
                        'kode_mk' => 'SEM-' . $sem['semester'],
                        'nama_mk' => 'Semester ' . $sem['semester'],
                        'sks' => $sem['sks'],
                        'nilai_angka' => 0,
                        'nilai_huruf' => '-',
                        'ip_semester' => $sem['ip_semester'],
                        'catatan' => 'Perkuliahan berjalan lancar.',
                    ]
                );
            }

            $course = $courses[$index % count($courses)];
            $nilaiAngka = 75 + (($index * 4) % 23);
            $nilaiHuruf = Akademik::hitungNilaiHuruf((float) $nilaiAngka);
            $ipSemester = round($baseIp, 2);
            $semester = $mahasiswa->status === 'Lulus' ? 8 : 3;

            Akademik::updateOrCreate(
                [
                    'mahasiswa_id' => $mahasiswa->id,
                    'kode_mk' => $course['kode_mk'],
                    'tahun_akademik' => '2026/2027 Ganjil',
                ],
                [
                    'semester' => $semester,
                    'status_perkuliahan' => $mahasiswa->status,
                    'nama_mk' => $course['nama_mk'],
                    'sks' => 24,
                    'nilai_angka' => $nilaiAngka,
                    'nilai_huruf' => $nilaiHuruf,
                    'ip_semester' => min($ipSemester, 4.00),
                    'catatan' => $mahasiswa->status === 'Cuti'
                        ? 'Pengajuan cuti akademik disetujui Dekanat.'
                        : ($mahasiswa->status === 'Lulus' ? 'Telah menyelesaikan yudisium.' : 'Perkuliahan berjalan lancar.'),
                ]
            );
        }
    }
}
