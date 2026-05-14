@extends('layouts.dosen')

@section('title', 'Daftar Mahasiswa')
@section('page-title', 'Daftar Mahasiswa')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dosen.matakuliah') }}">Mata Kuliah</a></li>
    <li class="breadcrumb-item active">Mahasiswa</li>
@endsection

@section('content')
<section class="section">
  <div class="row">
    <div class="col-lg-12">
      <div class="card shadow-sm border-0">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center mb-4 mt-3">
            <div>
                <h5 class="card-title p-0 m-0">Kelas: {{ $matakuliah->Nama_mk ?? '-' }}</h5>
                <small class="text-muted">Kode: {{ $matakuliah->Kode_mk ?? '-' }}</small>
            </div>
            <a href="{{ route('dosen.presensi.manage', $matakuliah->Kode_mk) }}" class="btn btn-success rounded-pill px-4 shadow-sm">
                <i class="bi bi-card-checklist me-1"></i> Kelola Presensi
            </a>
          </div>

          <div class="table-responsive">
            <table class="table table-hover align-middle datatable">
              <thead class="table-light">
                <tr>
                  <th style="width: 50px;" class="text-center">No</th>
                  <th>Mahasiswa</th>
                  <th class="text-center">Golongan/Kelas</th>
                  <th class="text-center">Aksi</th>
                </tr>
              </thead>
              <tbody>
                @foreach($mahasiswa as $m)
                <tr>
                  <td class="text-center text-muted small">{{ $loop->iteration }}</td>
                  <td>
                    <div class="d-flex align-items-center">
                      <div class="avatar-circle me-2 bg-primary-light text-primary" style="width: 35px; height: 35px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold;">
                        {{ strtoupper(substr($m->mahasiswa->Nama ?? 'M', 0, 1)) }}
                      </div>
                      <div>
                        <div class="fw-bold text-dark">{{ $m->mahasiswa->Nama ?? '-' }}</div>
                        <small class="text-muted">NIM: {{ $m->NIM }}</small>
                      </div>
                    </div>
                  </td>
                  <td class="text-center">
                    <span class="badge bg-info-light text-info border border-info-subtle">{{ $m->mahasiswa->golongan->nama_Gol ?? '-' }}</span>
                  </td>
                  <td class="text-center">
                    <button class="btn btn-outline-primary btn-sm rounded-pill" title="Lihat Profil">
                        <i class="bi bi-eye"></i>
                    </button>
                  </td>
                </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<style>
  .bg-primary-light { background-color: rgba(65, 84, 241, 0.1); }
  .bg-info-light { background-color: rgba(1, 202, 240, 0.1); }
  .table > :not(caption) > * > * {
    padding: 0.75rem 0.75rem;
  }
</style>
@endsection
