@extends('layouts.mahasiswa')

@section('title', 'Isi KRS')
@section('page-title', 'Pengisian Kartu Rencana Studi')

@section('breadcrumb')
    <li class="breadcrumb-item active">Isi KRS</li>
@endsection

@section('content')
<section class="section">
  <div class="row">
    <div class="col-lg-12">
      <div class="card shadow-sm border-0">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center mb-4 mt-3">
            <h5 class="card-title p-0 m-0">Daftar Mata Kuliah Tersedia</h5>
            <a href="{{ route('mahasiswa.krs.my') }}" class="btn btn-outline-primary rounded-pill btn-sm">
                <i class="bi bi-journal-check me-1"></i> Lihat KRS Saya
            </a>
          </div>

          <p class="text-muted mb-4">Silahkan pilih mata kuliah yang ingin Anda ambil untuk semester ini.</p>

          <div class="table-responsive">
            <table class="table table-hover align-middle datatable">
              <thead class="table-light">
                <tr>
                  <th style="width: 120px;">Kode MK</th>
                  <th>Nama Mata Kuliah</th>
                  <th class="text-center">SKS</th>
                  <th class="text-center">Semester</th>
                  <th class="text-center">Aksi</th>
                </tr>
              </thead>
              <tbody>
                @foreach($matakuliah as $mk)
                <tr>
                  <td class="fw-bold">{{ $mk->Kode_mk }}</td>
                  <td>
                    <div class="d-flex align-items-center">
                      <div class="avatar-circle me-2 bg-primary-light text-primary" style="width: 35px; height: 35px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                        <i class="bi bi-book"></i>
                      </div>
                      <span class="fw-semibold">{{ $mk->Nama_mk }}</span>
                    </div>
                  </td>
                  <td class="text-center">
                    <span class="badge bg-secondary-light text-secondary border border-secondary-subtle rounded-pill">
                      {{ $mk->sks }} SKS
                    </span>
                  </td>
                  <td class="text-center">
                    <span class="badge bg-info-light text-info">Semester {{ $mk->semester }}</span>
                  </td>
                  <td class="text-center">
                    <form action="{{ route('mahasiswa.krs.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="Kode_mk" value="{{ $mk->Kode_mk }}">
                        <button type="submit" class="btn btn-primary btn-sm rounded-pill px-3">
                            <i class="bi bi-plus-lg me-1"></i> Ambil MK
                        </button>
                    </form>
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
  .bg-secondary-light { background-color: rgba(108, 117, 125, 0.1); }
  .table > :not(caption) > * > * {
    padding: 1rem 0.75rem;
  }
</style>
@endsection
