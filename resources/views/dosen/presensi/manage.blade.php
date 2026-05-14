@extends('layouts.dosen')

@section('title', 'Manajemen Presensi')
@section('page-title', 'Kelola Kehadiran Mahasiswa')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dosen.presensi.index') }}">Presensi</a></li>
    <li class="breadcrumb-item active">Kelola</li>
@endsection

@section('content')
<section class="section">
  <div class="row">
    <div class="col-lg-12">
      <div class="card shadow-sm border-0">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center mb-4 mt-3">
            <div>
                <h5 class="card-title p-0 m-0">Presensi: {{ $matakuliah->Nama_mk ?? '-' }}</h5>
                <p class="text-muted mb-0 small">Tanggal: <span class="fw-bold">{{ date('d M Y') }}</span></p>
            </div>
          </div>

          <form action="{{ route('dosen.presensi.store') }}" method="POST">
            @csrf
            <input type="hidden" name="Kode_mk" value="{{ $matakuliah->Kode_mk }}">
            
            <div class="table-responsive">
              <table class="table table-hover align-middle">
                <thead class="table-light">
                  <tr>
                    <th style="width: 50px;" class="text-center">No</th>
                    <th>Mahasiswa</th>
                    <th class="text-center">Status Kehadiran</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($mahasiswa as $m)
                  <tr>
                    <td class="text-center text-muted small">{{ $loop->iteration }}</td>
                    <td>
                      <div class="fw-bold text-dark">{{ $m->mahasiswa->Nama ?? '-' }}</div>
                      <small class="text-muted">NIM: {{ $m->NIM }}</small>
                    </td>
                    <td class="text-center">
                      <div class="d-flex justify-content-center gap-3">
                        @php
                            $currentStatus = $presensi[$m->NIM]->status_kehadiran ?? '';
                        @endphp
                        <div class="form-check">
                          <input class="form-check-input" type="radio" name="kehadiran[{{ $m->NIM }}]" id="h_{{ $m->NIM }}" value="Hadir" {{ $currentStatus == 'Hadir' ? 'checked' : '' }} required>
                          <label class="form-check-label text-success fw-bold" for="h_{{ $m->NIM }}">H</label>
                        </div>
                        <div class="form-check">
                          <input class="form-check-input" type="radio" name="kehadiran[{{ $m->NIM }}]" id="i_{{ $m->NIM }}" value="Izin" {{ $currentStatus == 'Izin' ? 'checked' : '' }}>
                          <label class="form-check-label text-warning fw-bold" for="i_{{ $m->NIM }}">I</label>
                        </div>
                        <div class="form-check">
                          <input class="form-check-input" type="radio" name="kehadiran[{{ $m->NIM }}]" id="s_{{ $m->NIM }}" value="Sakit" {{ $currentStatus == 'Sakit' ? 'checked' : '' }}>
                          <label class="form-check-label text-info fw-bold" for="s_{{ $m->NIM }}">S</label>
                        </div>
                        <div class="form-check">
                          <input class="form-check-input" type="radio" name="kehadiran[{{ $m->NIM }}]" id="a_{{ $m->NIM }}" value="Alpha" {{ $currentStatus == 'Alpha' ? 'checked' : '' }}>
                          <label class="form-check-label text-danger fw-bold" for="a_{{ $m->NIM }}">A</label>
                        </div>
                      </div>
                    </td>
                  </tr>
                  @endforeach
                </tbody>
              </table>
            </div>

            <div class="mt-4 pt-3 border-top d-flex justify-content-end gap-2">
              <a href="{{ route('dosen.presensi.index') }}" class="btn btn-light px-4 rounded-pill">Batal</a>
              <button type="submit" class="btn btn-success px-4 rounded-pill shadow-sm">
                  <i class="bi bi-save me-1"></i> Simpan Presensi Hari Ini
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<style>
  .table > :not(caption) > * > * {
    padding: 1rem 0.75rem;
  }
  .form-check-input:checked[value="Hadir"] { background-color: #198754; border-color: #198754; }
  .form-check-input:checked[value="Izin"] { background-color: #ffc107; border-color: #ffc107; }
  .form-check-input:checked[value="Sakit"] { background-color: #0dcaf0; border-color: #0dcaf0; }
  .form-check-input:checked[value="Alpha"] { background-color: #dc3545; border-color: #dc3545; }
</style>
@endsection
