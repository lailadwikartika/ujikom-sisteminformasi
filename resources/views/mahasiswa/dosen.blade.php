@extends('layouts.mahasiswa')

@section('title', 'Dosen Pengampu')
@section('page-title', 'Dosen Pengampu Mata Kuliah Saya')

@section('breadcrumb')
    <li class="breadcrumb-item active">Dosen</li>
@endsection

@section('content')
<section class="section">
  <div class="row">
    @forelse($pengampu as $p)
    <div class="col-lg-6">
      <div class="card shadow-sm border-0 mb-4 h-100">
        <div class="card-body p-4">
          <div class="d-flex align-items-center mb-4">
            <div class="avatar-circle bg-primary text-white me-3 shadow-sm" style="width: 60px; height: 60px; font-size: 24px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold;">
              {{ strtoupper(substr($p->dosen->Nama ?? 'D', 0, 1)) }}
            </div>
            <div>
              <h5 class="fw-bold mb-0 text-dark">{{ $p->dosen->Nama ?? '-' }}</h5>
              <small class="text-muted">NIP: {{ $p->NIP }}</small>
            </div>
          </div>
          
          <div class="p-3 rounded-3 bg-light border-start border-4 border-primary">
            <small class="text-muted d-block mb-1">Mengampu Mata Kuliah:</small>
            <h6 class="fw-bold text-primary mb-0">{{ $p->matakuliah->Nama_mk ?? '-' }}</h6>
            <small class="text-muted">{{ $p->Kode_mk }}</small>
          </div>
          
          <div class="mt-4 pt-3 border-top d-flex justify-content-between align-items-center">
            <div class="d-flex gap-2">
                <span class="badge bg-info-light text-info"><i class="bi bi-envelope me-1"></i> Email</span>
                <span class="badge bg-success-light text-success"><i class="bi bi-whatsapp me-1"></i> Hubungi</span>
            </div>
          </div>
        </div>
      </div>
    </div>
    @empty
    <div class="col-12 text-center py-5">
        <div class="mb-3 text-muted">
            <i class="bi bi-person-x" style="font-size: 3rem;"></i>
        </div>
        <p class="text-muted">Data dosen pengampu belum tersedia untuk mata kuliah yang Anda ambil.</p>
    </div>
    @endforelse
  </div>
</section>

<style>
  .bg-primary-light { background-color: rgba(65, 84, 241, 0.1); }
  .bg-info-light { background-color: rgba(1, 202, 240, 0.1); }
  .bg-success-light { background-color: rgba(46, 202, 106, 0.1); }
</style>
@endsection
