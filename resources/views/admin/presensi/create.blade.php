@extends('layouts.admin')

@section('title', 'Catat Presensi')
@section('page-title', 'Catat Kehadiran Mahasiswa')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.presensi.index') }}">Presensi</a></li>
    <li class="breadcrumb-item active">Tambah</li>
@endsection

@section('content')
    <section class="section">
      <div class="row">
        <div class="col-lg-12">
          <div class="card shadow-sm">
            <div class="card-body">
              <h5 class="card-title">Form Presensi</h5>

              <form action="{{ route('admin.presensi.store') }}" method="POST">
                @csrf
                <div class="row g-3">
                  <div class="col-md-6">
                    <label for="hari" class="form-label fw-semibold">Hari</label>
                    <div class="input-group">
                      <span class="input-group-text bg-light"><i class="bi bi-calendar-day"></i></span>
                      <select class="form-select" name="hari" id="hari" required>
                        <option value="">Pilih Hari</option>
                        <option value="Senin">Senin</option>
                        <option value="Selasa">Selasa</option>
                        <option value="Rabu">Rabu</option>
                        <option value="Kamis">Kamis</option>
                        <option value="Jumat">Jumat</option>
                        <option value="Sabtu">Sabtu</option>
                      </select>
                    </div>
                  </div>

                  <div class="col-md-6">
                    <label for="tanggal" class="form-label fw-semibold">Tanggal</label>
                    <div class="input-group">
                      <span class="input-group-text bg-light"><i class="bi bi-calendar-event"></i></span>
                      <input type="date" class="form-control" name="tanggal" id="tanggal" value="{{ date('Y-m-d') }}" required>
                    </div>
                  </div>

                  <div class="col-md-6">
                    <label for="NIM" class="form-label fw-semibold">Mahasiswa</label>
                    <div class="input-group">
                      <span class="input-group-text bg-light"><i class="bi bi-person"></i></span>
                      <select class="form-select" name="NIM" id="NIM" required>
                        <option value="">Pilih Mahasiswa</option>
                        @foreach($mahasiswa as $m)
                            <option value="{{ $m->NIM }}">{{ $m->Nama }} ({{ $m->NIM }})</option>
                        @endforeach
                      </select>
                    </div>
                  </div>

                  <div class="col-md-6">
                    <label for="Kode_mk" class="form-label fw-semibold">Mata Kuliah</label>
                    <div class="input-group">
                      <span class="input-group-text bg-light"><i class="bi bi-book"></i></span>
                      <select class="form-select" name="Kode_mk" id="Kode_mk" required>
                        <option value="">Pilih Mata Kuliah</option>
                        @foreach($matakuliah as $mk)
                            <option value="{{ $mk->Kode_mk }}">{{ $mk->Nama_mk }} ({{ $mk->Kode_mk }})</option>
                        @endforeach
                      </select>
                    </div>
                  </div>

                  <div class="col-md-12">
                    <label class="form-label fw-semibold d-block">Status Kehadiran</label>
                    <div class="d-flex gap-4 p-2 bg-light rounded border">
                      <div class="form-check">
                        <input class="form-check-input" type="radio" name="status_kehadiran" id="hadir" value="Hadir" checked required>
                        <label class="form-check-label text-success fw-bold" for="hadir">Hadir</label>
                      </div>
                      <div class="form-check">
                        <input class="form-check-input" type="radio" name="status_kehadiran" id="izin" value="Izin">
                        <label class="form-check-label text-warning fw-bold" for="izin">Izin</label>
                      </div>
                      <div class="form-check">
                        <input class="form-check-input" type="radio" name="status_kehadiran" id="sakit" value="Sakit">
                        <label class="form-check-label text-info fw-bold" for="sakit">Sakit</label>
                      </div>
                      <div class="form-check">
                        <input class="form-check-input" type="radio" name="status_kehadiran" id="alpha" value="Alpha">
                        <label class="form-check-label text-danger fw-bold" for="alpha">Alpha</label>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="mt-4 pt-3 border-top d-flex justify-content-end gap-2">
                  <a href="{{ route('admin.presensi.index') }}" class="btn btn-light px-4">
                    <i class="bi bi-arrow-left me-1"></i> Batal
                  </a>
                  <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-save me-1"></i> Simpan Presensi
                  </button>
                </div>
              </form>

            </div>
          </div>
        </div>
      </div>
    </section>
@endsection
