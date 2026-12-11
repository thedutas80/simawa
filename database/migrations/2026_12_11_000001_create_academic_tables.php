<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('program_studis', function (Blueprint $table) {
            $table->id();
            $table->string('kode_prodi', 20)->unique();
            $table->string('nama_prodi', 120);
            $table->string('jenjang', 10)->default('S1');
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('mahasiswas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->foreignId('program_studi_id')->constrained('program_studis')->restrictOnDelete();
            $table->string('nim', 20)->unique();
            $table->unsignedSmallInteger('angkatan');
            $table->unsignedTinyInteger('semester_aktif')->default(1);
            $table->unsignedSmallInteger('total_sks_kumulatif')->default(0);
            $table->string('status', 20)->default('aktif')->index();
            $table->timestamps();

            $table->index(['program_studi_id', 'status']);
        });

        Schema::create('dosens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_studi_id')->constrained('program_studis')->restrictOnDelete();
            $table->string('nidn', 20)->unique();
            $table->string('nama_dosen', 120);
            $table->string('email')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('mata_kuliahs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_studi_id')->constrained('program_studis')->restrictOnDelete();
            $table->string('kode_mata_kuliah', 20)->unique();
            $table->string('nama_mata_kuliah', 120);
            $table->unsignedTinyInteger('sks');
            $table->unsignedTinyInteger('semester_rekomendasi');
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('ruang_kelas', function (Blueprint $table) {
            $table->id();
            $table->string('kode_ruang', 20)->unique();
            $table->string('nama_ruang', 80);
            $table->unsignedSmallInteger('kapasitas');
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('tahun_akademiks', function (Blueprint $table) {
            $table->id();
            $table->string('tahun_akademik', 9);
            $table->string('semester', 10);
            $table->boolean('is_active')->default(false)->index();
            $table->unsignedTinyInteger('batas_sks')->default(24);
            $table->timestamps();

            $table->unique(['tahun_akademik', 'semester']);
        });

        Schema::create('jadwal_kuliahs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mata_kuliah_id')->constrained('mata_kuliahs')->restrictOnDelete();
            $table->foreignId('dosen_id')->constrained('dosens')->restrictOnDelete();
            $table->foreignId('ruang_kelas_id')->constrained('ruang_kelas')->restrictOnDelete();
            $table->foreignId('tahun_akademik_id')->constrained('tahun_akademiks')->restrictOnDelete();
            $table->string('hari', 10);
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->timestamps();

            $table->index(['tahun_akademik_id', 'hari', 'jam_mulai']);
            $table->index(['dosen_id', 'tahun_akademik_id']);
            $table->index(['ruang_kelas_id', 'tahun_akademik_id']);
        });

        Schema::create('krs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mahasiswa_id')->constrained('mahasiswas')->cascadeOnDelete();
            $table->foreignId('tahun_akademik_id')->constrained('tahun_akademiks')->restrictOnDelete();
            $table->unsignedSmallInteger('total_sks')->default(0);
            $table->timestamps();

            $table->unique(['mahasiswa_id', 'tahun_akademik_id']);
        });

        Schema::create('krs_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('krs_id')->constrained('krs')->cascadeOnDelete();
            $table->foreignId('jadwal_kuliah_id')->constrained('jadwal_kuliahs')->restrictOnDelete();
            $table->timestamps();

            $table->unique(['krs_id', 'jadwal_kuliah_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('krs_details');
        Schema::dropIfExists('krs');
        Schema::dropIfExists('jadwal_kuliahs');
        Schema::dropIfExists('tahun_akademiks');
        Schema::dropIfExists('ruang_kelas');
        Schema::dropIfExists('mata_kuliahs');
        Schema::dropIfExists('dosens');
        Schema::dropIfExists('mahasiswas');
        Schema::dropIfExists('program_studis');
    }
};
