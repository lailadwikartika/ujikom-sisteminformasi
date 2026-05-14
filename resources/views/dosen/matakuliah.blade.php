@extends('layouts.dosen')

@section('title', 'Mata Kuliah Diampu')
@section('page-title', 'Daftar Mata Kuliah Diampu')

@section('breadcrumb')
    <li class="breadcrumb-item active">Mata Kuliah</li>
@endsection

@section('content')
<section class="section">
  <div class="row">
    @forelse($pengampu as $p)
    <div class="col-lg-6">
      <div class="card shadow-sm border-0 mb-4 h-100 overflow-hidden">
        <div class="card-body p-0">
          <div class="p-4 bg-light border-bottom d-flex justify-content-between align-items-center">
            <div>
                <h5 class="fw-bold mb-0 text-dark">{{ $p->matakuliah->Nama_mk ?? '-' }}</h5>
                <small class="text-muted">Kode: {{ $p->Kode_mk }}</small>
            </div>
            <div class="bg-white rounded-circle shadow-sm d-flex align-items-center justify-content-center text-success" style="width: 50px; height: 50px; font-size: 20px;">
                <i class="bi bi-book"></i>
            </div>
          </div>
          <div class="p-4">
            <div class="row mb-4">
                <div class="col-6">
                    <small class="text-muted d-block">SKS</small>
                    <span class="fw-bold text-dark">{{ $p->matakuliah->sks ?? 0 }} SKS</span>
                </div>
                <div class="col-6">
                    <small class="text-muted d-block">Semester</small>
                    <span class="fw-bold text-dark">Semester {{ $p->matakuliah->semester ?? '-' }}</span>
                </div>
            </div>
            
            <div class="d-grid gap-2 d-md-flex justify-content-md-start">
              <a href="{{ route('dosen.mahasiswa', $p->Kode_mk) }}" class="btn btn-primary rounded-pill px-4 shadow-sm">
                  <i class="bi bi-people me-1"></i> Data Mahasiswa
              </a>
              <a href="{{ route('dosen.presensi.manage', $p->Kode_mk) }}" class="btn btn-outline-success rounded-pill px-4">
                  <i class="bi bi-card-checklist me-1"></i> Kelola Presensi
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
    @empty
    <div class="col-12 text-center py-5">
        <p class="text-muted">Anda tidak memiliki mata kuliah yang diampu.</p>
    </div>
    @endforelse
  </div>
</section>
@endsection
