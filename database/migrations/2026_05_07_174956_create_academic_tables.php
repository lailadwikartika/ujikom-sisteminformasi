<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('golongan', function (Blueprint $table) {
            $table->id('id_Gol');
            $table->string('nama_Gol');
            $table->timestamps();
        });

        Schema::create('dosen', function (Blueprint $table) {
            $table->string('NIP')->primary();
            $table->string('Nama');
            $table->text('Alamat');
            $table->string('Nohp');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });

        Schema::create('mahasiswa', function (Blueprint $table) {
            $table->string('NIM')->primary();
            $table->string('Nama');
            $table->text('Alamat');
            $table->string('Nohp');
            $table->integer('Semester');
            $table->unsignedBigInteger('id_Gol');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreign('id_Gol')->references('id_Gol')->on('golongan');
            $table->timestamps();
        });

        Schema::create('ruang', function (Blueprint $table) {
            $table->id('id_ruang');
            $table->string('nama_ruang');
            $table->timestamps();
        });

        Schema::create('matakuliah', function (Blueprint $table) {
            $table->string('Kode_mk')->primary();
            $table->string('Nama_mk');
            $table->integer('sks');
            $table->integer('semester');
            $table->timestamps();
        });

        Schema::create('jadwal_akademik', function (Blueprint $table) {
            $table->id();
            $table->string('hari');
            $table->string('Kode_mk');
            $table->unsignedBigInteger('id_ruang');
            $table->unsignedBigInteger('id_Gol');
            $table->foreign('Kode_mk')->references('Kode_mk')->on('matakuliah')->onDelete('cascade');
            $table->foreign('id_ruang')->references('id_ruang')->on('ruang')->onDelete('cascade');
            $table->foreign('id_Gol')->references('id_Gol')->on('golongan')->onDelete('cascade');
            $table->timestamps();
        });

        Schema::create('pengampu', function (Blueprint $table) {
            $table->id();
            $table->string('Kode_mk');
            $table->string('NIP');
            $table->foreign('Kode_mk')->references('Kode_mk')->on('matakuliah')->onDelete('cascade');
            $table->foreign('NIP')->references('NIP')->on('dosen')->onDelete('cascade');
            $table->timestamps();
        });

        Schema::create('krs', function (Blueprint $table) {
            $table->id();
            $table->string('NIM');
            $table->string('Kode_mk');
            $table->foreign('NIM')->references('NIM')->on('mahasiswa')->onDelete('cascade');
            $table->foreign('Kode_mk')->references('Kode_mk')->on('matakuliah')->onDelete('cascade');
            $table->timestamps();
        });

        Schema::create('presensi_akademik', function (Blueprint $table) {
            $table->id();
            $table->string('hari');
            $table->date('tanggal');
            $table->string('status_kehadiran');
            $table->string('NIM');
            $table->string('Kode_mk');
            $table->foreign('NIM')->references('NIM')->on('mahasiswa')->onDelete('cascade');
            $table->foreign('Kode_mk')->references('Kode_mk')->on('matakuliah')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('presensi_akademik');
        Schema::dropIfExists('krs');
        Schema::dropIfExists('pengampu');
        Schema::dropIfExists('jadwal_akademik');
        Schema::dropIfExists('matakuliah');
        Schema::dropIfExists('ruang');
        Schema::dropIfExists('mahasiswa');
        Schema::dropIfExists('dosen');
        Schema::dropIfExists('golongan');
    }
};
