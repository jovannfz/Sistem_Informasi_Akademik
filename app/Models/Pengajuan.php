<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pengajuan extends Model
{
    use HasFactory;

    protected $table = 'pengajuan';

    public const STATUS_MENUNGGU = 'Menunggu';
    public const STATUS_DIPROSES = 'Diproses';
    public const STATUS_DISETUJUI = 'Disetujui';
    public const STATUS_DITOLAK = 'Ditolak';

    public const STATUS_OPTIONS = [
        self::STATUS_MENUNGGU,
        self::STATUS_DIPROSES,
        self::STATUS_DISETUJUI,
        self::STATUS_DITOLAK,
    ];

    public const JENIS_OPTIONS = [
        'Surat Aktif Kuliah',
        'Cuti Kuliah',
        'Surat Keterangan Mahasiswa',
        'Pengajuan Lainnya',
    ];

    protected $fillable = [
        'nomor_pengajuan',
        'user_id',
        'mahasiswa_id',
        'nama_mahasiswa',
        'nim',
        'jenis_pengajuan',
        'alasan',
        'lampiran',
        'lampiran_nama',
        'status',
        'catatan_admin',
        'tanggal_pengajuan',
        'tanggal_keputusan',
        'decided_by',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_pengajuan' => 'datetime',
            'tanggal_keputusan' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function mahasiswa(): BelongsTo
    {
        return $this->belongsTo(Mahasiswa::class, 'mahasiswa_id');
    }

    public function decider(): BelongsTo
    {
        return $this->belongsTo(User::class, 'decided_by');
    }

    public function riwayat(): HasMany
    {
        return $this->hasMany(RiwayatPengajuan::class, 'pengajuan_id')->orderByDesc('created_at')->orderByDesc('id');
    }

    public static function generateNomorPengajuan(): string
    {
        $prefix = 'PGJ-' . now()->format('Ymd') . '-';
        $latest = static::where('nomor_pengajuan', 'like', $prefix . '%')
            ->orderByDesc('id')
            ->value('nomor_pengajuan');

        $nextNumber = 1;
        if ($latest) {
            $parts = explode('-', $latest);
            $nextNumber = ((int) end($parts)) + 1;
        }

        return $prefix . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
    }

    public function isLampiranImage(): bool
    {
        if (! $this->lampiran) {
            return false;
        }

        $ext = strtolower(pathinfo($this->lampiran, PATHINFO_EXTENSION));

        return in_array($ext, ['jpg', 'jpeg', 'png'], true);
    }
}
