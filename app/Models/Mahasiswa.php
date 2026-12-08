<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Mahasiswa extends Model
{
    use HasFactory;

    protected $table = 'mahasiswa';

    public const PROGRAM_STUDI_OPTIONS = [
        'Informatika',
        'Sistem Informasi',
        'Desain Komunikasi Visual',
        'Manajemen Informatika',
    ];

    public const STATUS_OPTIONS = [
        'Aktif',
        'Cuti',
        'Non-Aktif',
    ];

    protected $fillable = [
        'nim',
        'nama',
        'tempat_lahir',
        'tanggal_lahir',
        'email',
        'program_studi_id',
        'program_studi',
        'angkatan',
        'jenis_kelamin',
        'no_hp',
        'alamat',
        'status',
        'foto',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
            'angkatan' => 'integer',
        ];
    }

    public function programStudi(): BelongsTo
    {
        return $this->belongsTo(ProgramStudi::class, 'program_studi_id');
    }

    public function akademiks(): HasMany
    {
        return $this->hasMany(Akademik::class, 'mahasiswa_id');
    }

    public function getNamaProgramStudiAttribute(): string
    {
        return $this->programStudi?->nama_prodi ?? $this->program_studi;
    }
}
