<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\LoginController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

use App\Http\Controllers\AdminController;

Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    
    // Mahasiswa
    Route::get('/mahasiswa', [AdminController::class, 'mahasiswaIndex'])->name('admin.mahasiswa.index');
    Route::get('/mahasiswa/create', [AdminController::class, 'mahasiswaCreate'])->name('admin.mahasiswa.create');
    Route::post('/mahasiswa', [AdminController::class, 'mahasiswaStore'])->name('admin.mahasiswa.store');
    Route::get('/mahasiswa/{nim}/edit', [AdminController::class, 'mahasiswaEdit'])->name('admin.mahasiswa.edit');
    Route::put('/mahasiswa/{nim}', [AdminController::class, 'mahasiswaUpdate'])->name('admin.mahasiswa.update');
    Route::delete('/mahasiswa/{nim}', [AdminController::class, 'mahasiswaDestroy'])->name('admin.mahasiswa.destroy');
    
    // Dosen
    Route::get('/dosen', [AdminController::class, 'dosenIndex'])->name('admin.dosen.index');
    Route::get('/dosen/create', [AdminController::class, 'dosenCreate'])->name('admin.dosen.create');
    Route::post('/dosen', [AdminController::class, 'dosenStore'])->name('admin.dosen.store');
    Route::get('/dosen/{nip}/edit', [AdminController::class, 'dosenEdit'])->name('admin.dosen.edit');
    Route::put('/dosen/{nip}', [AdminController::class, 'dosenUpdate'])->name('admin.dosen.update');
    Route::delete('/dosen/{nip}', [AdminController::class, 'dosenDestroy'])->name('admin.dosen.destroy');
    
    // Matakuliah
    Route::get('/matakuliah', [AdminController::class, 'matakuliahIndex'])->name('admin.matakuliah.index');
    Route::get('/matakuliah/create', [AdminController::class, 'matakuliahCreate'])->name('admin.matakuliah.create');
    Route::post('/matakuliah', [AdminController::class, 'matakuliahStore'])->name('admin.matakuliah.store');
    Route::get('/matakuliah/{kode}/edit', [AdminController::class, 'matakuliahEdit'])->name('admin.matakuliah.edit');
    Route::put('/matakuliah/{kode}', [AdminController::class, 'matakuliahUpdate'])->name('admin.matakuliah.update');
    Route::delete('/matakuliah/{kode}', [AdminController::class, 'matakuliahDestroy'])->name('admin.matakuliah.destroy');
    
    // Ruang
    Route::get('/ruang', [AdminController::class, 'ruangIndex'])->name('admin.ruang.index');
    Route::post('/ruang', [AdminController::class, 'ruangStore'])->name('admin.ruang.store');
    Route::delete('/ruang/{id}', [AdminController::class, 'ruangDestroy'])->name('admin.ruang.destroy');
    
    // Golongan
    Route::get('/golongan', [AdminController::class, 'golonganIndex'])->name('admin.golongan.index');
    Route::post('/golongan', [AdminController::class, 'golonganStore'])->name('admin.golongan.store');
    Route::delete('/golongan/{id}', [AdminController::class, 'golonganDestroy'])->name('admin.golongan.destroy');
    
    // Akademik
    Route::get('/jadwal', [AdminController::class, 'jadwalIndex'])->name('admin.jadwal.index');
    Route::get('/jadwal/create', [AdminController::class, 'jadwalCreate'])->name('admin.jadwal.create');
    Route::post('/jadwal', [AdminController::class, 'jadwalStore'])->name('admin.jadwal.store');
    Route::get('/jadwal/{id}/edit', [AdminController::class, 'jadwalEdit'])->name('admin.jadwal.edit');
    Route::put('/jadwal/{id}', [AdminController::class, 'jadwalUpdate'])->name('admin.jadwal.update');
    Route::delete('/jadwal/{id}', [AdminController::class, 'jadwalDestroy'])->name('admin.jadwal.destroy');
    Route::get('/pengampu', [AdminController::class, 'pengampuIndex'])->name('admin.pengampu.index');
    Route::get('/pengampu/create', [AdminController::class, 'pengampuCreate'])->name('admin.pengampu.create');
    Route::post('/pengampu', [AdminController::class, 'pengampuStore'])->name('admin.pengampu.store');
    Route::get('/pengampu/{id}/edit', [AdminController::class, 'pengampuEdit'])->name('admin.pengampu.edit');
    Route::put('/pengampu/{id}', [AdminController::class, 'pengampuUpdate'])->name('admin.pengampu.update');
    Route::delete('/pengampu/{id}', [AdminController::class, 'pengampuDestroy'])->name('admin.pengampu.destroy');
    // Akademik
    Route::get('/krs', [AdminController::class, 'krsIndex'])->name('admin.krs.index');
    Route::get('/krs/create', [AdminController::class, 'krsCreate'])->name('admin.krs.create');
    Route::post('/krs', [AdminController::class, 'krsStore'])->name('admin.krs.store');
    Route::get('/krs/{id}/edit', [AdminController::class, 'krsEdit'])->name('admin.krs.edit');
    Route::put('/krs/{id}', [AdminController::class, 'krsUpdate'])->name('admin.krs.update');
    Route::delete('/krs/{id}', [AdminController::class, 'krsDestroy'])->name('admin.krs.destroy');
    Route::get('/presensi', [AdminController::class, 'presensiIndex'])->name('admin.presensi.index');
    Route::get('/presensi/create', [AdminController::class, 'presensiCreate'])->name('admin.presensi.create');
    Route::post('/presensi', [AdminController::class, 'presensiStore'])->name('admin.presensi.store');
    Route::get('/presensi/{id}/edit', [AdminController::class, 'presensiEdit'])->name('admin.presensi.edit');
    Route::put('/presensi/{id}', [AdminController::class, 'presensiUpdate'])->name('admin.presensi.update');
    Route::delete('/presensi/{id}', [AdminController::class, 'presensiDestroy'])->name('admin.presensi.destroy');
    
    // Laporan
    Route::get('/laporan/presensi', [AdminController::class, 'laporanPresensi'])->name('admin.laporan.presensi');
    Route::get('/laporan/jadwal', [AdminController::class, 'laporanJadwal'])->name('admin.laporan.jadwal');
    Route::get('/laporan/krs', [AdminController::class, 'laporanKRS'])->name('admin.laporan.krs');
});

use App\Http\Controllers\DosenController;

Route::middleware(['auth', 'role:dosen'])->prefix('dosen')->group(function () {
    Route::get('/dashboard', [DosenController::class, 'dashboard'])->name('dosen.dashboard');
    Route::get('/jadwal', [DosenController::class, 'jadwal'])->name('dosen.jadwal');
    Route::get('/matakuliah', [DosenController::class, 'matakuliah'])->name('dosen.matakuliah');
    Route::get('/mahasiswa/{kode_mk}', [DosenController::class, 'mahasiswa'])->name('dosen.mahasiswa');
    
    // Presensi
    Route::get('/presensi', [DosenController::class, 'presensiIndex'])->name('dosen.presensi.index');
    Route::get('/presensi/manage/{kode_mk}', [DosenController::class, 'presensiManage'])->name('dosen.presensi.manage');
    Route::post('/presensi/store', [DosenController::class, 'presensiStore'])->name('dosen.presensi.store');
    
    Route::get('/ruang', [DosenController::class, 'ruang'])->name('dosen.ruang');
});

use App\Http\Controllers\MahasiswaController;

Route::middleware(['auth', 'role:mahasiswa'])->prefix('mahasiswa')->group(function () {
    Route::get('/dashboard', [MahasiswaController::class, 'dashboard'])->name('mahasiswa.dashboard');
    Route::get('/profile', [MahasiswaController::class, 'profile'])->name('mahasiswa.profile');
    
    // KRS
    Route::get('/krs', [MahasiswaController::class, 'krsIndex'])->name('mahasiswa.krs.index');
    Route::post('/krs', [MahasiswaController::class, 'krsStore'])->name('mahasiswa.krs.store');
    Route::get('/my-krs', [MahasiswaController::class, 'myKrs'])->name('mahasiswa.krs.my');
    
    // Akademik
    Route::get('/jadwal', [MahasiswaController::class, 'jadwal'])->name('mahasiswa.jadwal');
    Route::get('/ruang', [MahasiswaController::class, 'ruang'])->name('mahasiswa.ruang');
    Route::get('/dosen', [MahasiswaController::class, 'dosen'])->name('mahasiswa.dosen');
    
    // Presensi
    Route::get('/presensi', [MahasiswaController::class, 'presensiIndex'])->name('mahasiswa.presensi.index');
    Route::post('/presensi', [MahasiswaController::class, 'presensiStore'])->name('mahasiswa.presensi.store');
    Route::get('/presensi/history', [MahasiswaController::class, 'presensiHistory'])->name('mahasiswa.presensi.history');
});
