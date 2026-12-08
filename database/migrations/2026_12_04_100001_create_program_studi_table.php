<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('program_studi', function (Blueprint $table) {
            $table->id();
            $table->string('kode_prodi', 20)->unique();
            $table->string('nama_prodi', 100)->unique();
            $table->string('jenjang', 10)->default('S1');
            $table->string('fakultas', 120)->default('Fakultas Teknologi dan Desain');
            $table->string('akreditasi', 20)->default('Baik Sekali');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('program_studi');
    }
};
