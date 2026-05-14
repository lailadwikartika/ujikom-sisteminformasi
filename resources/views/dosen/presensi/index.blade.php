@extends('layouts.dosen')

@section('title', 'Kelola Presensi')
@section('page-title', 'Kelola Presensi Mahasiswa')

@section('breadcrumb')
    <li class="breadcrumb-item active">Presensi</li>
@endsection

@section('content')
<section class="section">
  <div class="row">
    @forelse($pengampu as $p)
    <div class="col-lg-6">
      <div class="card shadow-sm border-0 mb-4 h-100 overflow-hidden">
        <div class="card-body p-4">
          <div class="d-flex justify-content-between align-items-center mb-3">
              <h5 class="fw-bold mb-0 text-dark">{{ $p->matakuliah->Nama_mk ?? '-' }}</h5>
              <div class="bg-success-light text-success rounded-circle d-flex align-items-center justify-content-center" style="width: 45px; height: 45px; font-size: 20px;">
                  <i class="bi bi-card-checklist"></i>
              </div>
          </div>
          <p class="text-muted small mb-4">Silahkan pilih kelas ini untuk mengelola kehadiran mahasiswa hari ini atau melihat riwayat presensi.</p>
          
          <div class="d-grid gap-2">
            <a href="{{ route('dosen.presensi.manage', $p->Kode_mk) }}" class="btn btn-success rounded-pill shadow-sm">
                <i class="bi bi-pencil-square me-1"></i> Mulai Presensi Hari Ini
            </a>
            <a href="{{ route('dosen.mahasiswa', $p->Kode_mk) }}" class="btn btn-outline-primary rounded-pill">
                <i class="bi bi-people me-1"></i> Lihat Daftar Mahasiswa
            </a>
          </div>
        </div>
      </div>
    </div>
    @empty
    <div class="col-12 text-center py-5">
        <p class="text-muted">Data mata kuliah belum tersedia.</p>
    </div>
    @endforelse
  </div>
</section>

<style>
  .bg-success-light { background-color: rgba(25, 135, 84, 0.1); }
</style>
@endsection
