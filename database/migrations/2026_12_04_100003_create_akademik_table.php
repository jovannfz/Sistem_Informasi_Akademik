<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('akademik', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mahasiswa_id')->constrained('mahasiswa')->cascadeOnDelete();
            $table->unsignedTinyInteger('semester');
            $table->string('tahun_akademik', 20);
            $table->enum('status_perkuliahan', ['Aktif', 'Cuti', 'Lulus', 'Non-Aktif'])->default('Aktif');
            $table->string('kode_mk', 20);
            $table->string('nama_mk', 120);
            $table->unsignedTinyInteger('sks')->default(3);
            $table->decimal('nilai_angka', 5, 2)->default(0);
            $table->string('nilai_huruf', 3)->default('A');
            $table->decimal('ip_semester', 3, 2)->nullable();
            $table->string('catatan', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('akademik');
    }
};
