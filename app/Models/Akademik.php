<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Akademik extends Model
{
    use HasFactory;

    protected $table = 'akademik';

    public const STATUS_PERKULIAHAN_OPTIONS = [
        'Aktif',
        'Cuti',
        'Non-Aktif',
    ];

    public const NILAI_HURUF_OPTIONS = [
        'A',
        'A-',
        'B+',
        'B',
        'B-',
        'C+',
        'C',
        'D',
        'E',
    ];

    protected $fillable = [
        'mahasiswa_id',
        'semester',
        'tahun_akademik',
        'status_perkuliahan',
        'kode_mk',
        'nama_mk',
        'sks',
        'nilai_angka',
        'nilai_huruf',
        'ip_semester',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'semester' => 'integer',
            'sks' => 'integer',
            'nilai_angka' => 'decimal:2',
            'ip_semester' => 'decimal:2',
        ];
    }

    public static function hitungNilaiHuruf(float $nilaiAngka): string
    {
        return match (true) {
            $nilaiAngka >= 85 => 'A',
            $nilaiAngka >= 80 => 'A-',
            $nilaiAngka >= 75 => 'B+',
            $nilaiAngka >= 70 => 'B',
            $nilaiAngka >= 65 => 'B-',
            $nilaiAngka >= 60 => 'C+',
            $nilaiAngka >= 55 => 'C',
            $nilaiAngka >= 40 => 'D',
            default => 'E',
        };
    }

    public function mahasiswa(): BelongsTo
    {
        return $this->belongsTo(Mahasiswa::class, 'mahasiswa_id');
    }
}
