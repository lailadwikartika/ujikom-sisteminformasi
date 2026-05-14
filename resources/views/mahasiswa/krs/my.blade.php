@extends('layouts.mahasiswa')

@section('title', 'KRS Saya')
@section('page-title', 'Kartu Rencana Studi Diambil')

@section('breadcrumb')
    <li class="breadcrumb-item active">KRS Saya</li>
@endsection

@section('content')
<section class="section">
  <div class="row">
    <div class="col-lg-12">
      <div class="card shadow-sm border-0">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center mb-4 mt-3">
            <h5 class="card-title p-0 m-0">Mata Kuliah Terdaftar</h5>
            <div class="d-flex gap-2">
                <a href="{{ route('mahasiswa.krs.index') }}" class="btn btn-primary rounded-pill btn-sm">
                    <i class="bi bi-plus-lg me-1"></i> Tambah Mata Kuliah
                </a>
            </div>
          </div>

          <div class="table-responsive">
            <table class="table table-hover align-middle">
              <thead class="table-light">
                <tr>
                  <th style="width: 120px;">Kode MK</th>
                  <th>Nama Mata Kuliah</th>
                  <th class="text-center">SKS</th>
                  <th class="text-center">Semester</th>
                  <th class="text-center">Status</th>
                </tr>
              </thead>
              <tbody>
                @php $totalSks = 0; @endphp
                @forelse($krs as $k)
                @php $totalSks += $k->matakuliah->sks ?? 0; @endphp
                <tr>
                  <td class="fw-bold">{{ $k->Kode_mk }}</td>
                  <td>
                    <div class="d-flex align-items-center">
                      <div class="avatar-circle me-2 bg-success-light text-success" style="width: 35px; height: 35px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                        <i class="bi bi-check2-circle"></i>
                      </div>
                      <span class="fw-semibold text-dark">{{ $k->matakuliah->Nama_mk ?? '-' }}</span>
                    </div>
                  </td>
                  <td class="text-center">
                    <span class="badge bg-primary-light text-primary border border-primary-subtle rounded-pill">
                      {{ $k->matakuliah->sks ?? 0 }} SKS
                    </span>
                  </td>
                  <td class="text-center text-muted">
                    Semester {{ $k->matakuliah->semester ?? '-' }}
                  </td>
                  <td class="text-center">
                    <span class="badge bg-success">Terdaftar</span>
                  </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-5">
                        <div class="mb-3">
                            <i class="bi bi-journal-x text-muted" style="font-size: 3rem;"></i>
                        </div>
                        <p class="text-muted">Belum ada mata kuliah yang diambil.</p>
                        <a href="{{ route('mahasiswa.krs.index') }}" class="btn btn-primary rounded-pill">Isi KRS Sekarang</a>
                    </td>
                </tr>
                @endforelse
              </tbody>
              @if($krs->count() > 0)
              <tfoot class="table-light">
                <tr>
                    <td colspan="2" class="text-end fw-bold">Total SKS Diambil:</td>
                    <td class="text-center fw-bold text-primary" style="font-size: 1.1rem;">{{ $totalSks }}</td>
                    <td colspan="2"></td>
                </tr>
              </tfoot>
              @endif
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<style>
  .bg-success-light { background-color: rgba(46, 202, 106, 0.1); }
  .bg-primary-light { background-color: rgba(65, 84, 241, 0.1); }
</style>
@endsection
