@extends('layouts.mahasiswa')

@section('title', 'Ruang Kuliah')
@section('page-title', 'Daftar Ruang Perkuliahan')

@section('breadcrumb')
    <li class="breadcrumb-item active">Ruang</li>
@endsection

@section('content')
<section class="section">
  <div class="row">
    @forelse($ruang as $r)
    <div class="col-md-4 col-sm-6">
      <div class="card shadow-sm border-0 mb-4 overflow-hidden h-100">
        <div class="card-body p-0">
          <div class="p-4 bg-light text-center border-bottom">
            <div class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-white text-primary mx-auto shadow-sm" style="width: 60px; height: 60px; font-size: 24px;">
              <i class="bi bi-building"></i>
            </div>
            <h5 class="fw-bold mt-3 mb-1">{{ $r->nama_ruang }}</h5>
            <span class="badge bg-primary-light text-primary border border-primary-subtle rounded-pill">Ruang Teori</span>
          </div>
          <div class="p-4">
            <div class="d-flex justify-content-between mb-2">
                <span class="text-muted">ID Ruang</span>
                <span class="fw-bold text-dark">{{ $r->id_ruang }}</span>
            </div>
            <div class="d-flex justify-content-between align-items-center">
                <span class="text-muted">Fasilitas</span>
                <span class="text-dark small">Lengkap (AC, Projector)</span>
            </div>
          </div>
        </div>
      </div>
    </div>
    @empty
    <div class="col-12 text-center py-5">
        <p class="text-muted">Data ruang belum tersedia.</p>
    </div>
    @endforelse
  </div>
</section>

<style>
  .bg-primary-light { background-color: rgba(65, 84, 241, 0.1); }
</style>
@endsection
