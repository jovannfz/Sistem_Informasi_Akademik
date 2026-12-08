<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('mahasiswas') && ! Schema::hasTable('mahasiswa')) {
            Schema::rename('mahasiswas', 'mahasiswa');
        }

        Schema::table('mahasiswa', function (Blueprint $table) {
            if (! Schema::hasColumn('mahasiswa', 'program_studi_id')) {
                $table->foreignId('program_studi_id')
                    ->nullable()
                    ->after('email')
                    ->constrained('program_studi')
                    ->nullOnDelete();
            }
            if (! Schema::hasColumn('mahasiswa', 'tempat_lahir')) {
                $table->string('tempat_lahir', 100)->nullable()->after('nama');
            }
            if (! Schema::hasColumn('mahasiswa', 'tanggal_lahir')) {
                $table->date('tanggal_lahir')->nullable()->after('tempat_lahir');
            }
        });
    }

    public function down(): void
    {
        Schema::table('mahasiswa', function (Blueprint $table) {
            if (Schema::hasColumn('mahasiswa', 'program_studi_id')) {
                $table->dropConstrainedForeignId('program_studi_id');
            }
            if (Schema::hasColumn('mahasiswa', 'tanggal_lahir')) {
                $table->dropColumn('tanggal_lahir');
            }
            if (Schema::hasColumn('mahasiswa', 'tempat_lahir')) {
                $table->dropColumn('tempat_lahir');
            }
        });

        if (Schema::hasTable('mahasiswa') && ! Schema::hasTable('mahasiswas')) {
            Schema::rename('mahasiswa', 'mahasiswas');
        }
    }
};
