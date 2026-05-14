@extends('layouts.admin')

@section('title', 'Edit Presensi')
@section('page-title', 'Edit Kehadiran Mahasiswa')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.presensi.index') }}">Presensi</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@section('content')
    <section class="section">
      <div class="row">
        <div class="col-lg-12">
          <div class="card shadow-sm">
            <div class="card-body">
              <h5 class="card-title">Form Edit Presensi</h5>

              <form action="{{ route('admin.presensi.update', $presensi->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row g-3">
                  <div class="col-md-6">
                    <label for="hari" class="form-label fw-semibold">Hari</label>
                    <div class="input-group">
                      <span class="input-group-text bg-light"><i class="bi bi-calendar-day"></i></span>
                      <select class="form-select" name="hari" id="hari" required>
                        <option value="Senin" {{ $presensi->hari == 'Senin' ? 'selected' : '' }}>Senin</option>
                        <option value="Selasa" {{ $presensi->hari == 'Selasa' ? 'selected' : '' }}>Selasa</option>
                        <option value="Rabu" {{ $presensi->hari == 'Rabu' ? 'selected' : '' }}>Rabu</option>
                        <option value="Kamis" {{ $presensi->hari == 'Kamis' ? 'selected' : '' }}>Kamis</option>
                        <option value="Jumat" {{ $presensi->hari == 'Jumat' ? 'selected' : '' }}>Jumat</option>
                        <option value="Sabtu" {{ $presensi->hari == 'Sabtu' ? 'selected' : '' }}>Sabtu</option>
                      </select>
                    </div>
                  </div>

                  <div class="col-md-6">
                    <label for="tanggal" class="form-label fw-semibold">Tanggal</label>
                    <div class="input-group">
                      <span class="input-group-text bg-light"><i class="bi bi-calendar-event"></i></span>
                      <input type="date" class="form-control" name="tanggal" id="tanggal" value="{{ $presensi->tanggal }}" required>
                    </div>
                  </div>

                  <div class="col-md-6">
                    <label for="NIM" class="form-label fw-semibold">Mahasiswa</label>
                    <div class="input-group">
                      <span class="input-group-text bg-light"><i class="bi bi-person"></i></span>
                      <select class="form-select" name="NIM" id="NIM" required>
                        @foreach($mahasiswa as $m)
                            <option value="{{ $m->NIM }}" {{ $presensi->NIM == $m->NIM ? 'selected' : '' }}>{{ $m->Nama }} ({{ $m->NIM }})</option>
                        @endforeach
                      </select>
                    </div>
                  </div>

                  <div class="col-md-6">
                    <label for="Kode_mk" class="form-label fw-semibold">Mata Kuliah</label>
                    <div class="input-group">
                      <span class="input-group-text bg-light"><i class="bi bi-book"></i></span>
                      <select class="form-select" name="Kode_mk" id="Kode_mk" required>
                        @foreach($matakuliah as $mk)
                            <option value="{{ $mk->Kode_mk }}" {{ $presensi->Kode_mk == $mk->Kode_mk ? 'selected' : '' }}>{{ $mk->Nama_mk }} ({{ $mk->Kode_mk }})</option>
                        @endforeach
                      </select>
                    </div>
                  </div>

                  <div class="col-md-12">
                    <label class="form-label fw-semibold d-block">Status Kehadiran</label>
                    <div class="d-flex gap-4 p-2 bg-light rounded border">
                      <div class="form-check">
                        <input class="form-check-input" type="radio" name="status_kehadiran" id="hadir" value="Hadir" {{ $presensi->status_kehadiran == 'Hadir' ? 'checked' : '' }} required>
                        <label class="form-check-label text-success fw-bold" for="hadir">Hadir</label>
                      </div>
                      <div class="form-check">
                        <input class="form-check-input" type="radio" name="status_kehadiran" id="izin" value="Izin" {{ $presensi->status_kehadiran == 'Izin' ? 'checked' : '' }}>
                        <label class="form-check-label text-warning fw-bold" for="izin">Izin</label>
                      </div>
                      <div class="form-check">
                        <input class="form-check-input" type="radio" name="status_kehadiran" id="sakit" value="Sakit" {{ $presensi->status_kehadiran == 'Sakit' ? 'checked' : '' }}>
                        <label class="form-check-label text-info fw-bold" for="sakit">Sakit</label>
                      </div>
                      <div class="form-check">
                        <input class="form-check-input" type="radio" name="status_kehadiran" id="alpha" value="Alpha" {{ $presensi->status_kehadiran == 'Alpha' ? 'checked' : '' }}>
                        <label class="form-check-label text-danger fw-bold" for="alpha">Alpha</label>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="mt-4 pt-3 border-top d-flex justify-content-end gap-2">
                  <a href="{{ route('admin.presensi.index') }}" class="btn btn-light px-4">
                    <i class="bi bi-arrow-left me-1"></i> Batal
                  </a>
                  <button type="submit" class="btn btn-warning px-4">
                    <i class="bi bi-save me-1"></i> Perbarui Presensi
                  </button>
                </div>
              </form>

            </div>
          </div>
        </div>
      </div>
    </section>
@endsection
