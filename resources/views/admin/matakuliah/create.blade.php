@extends('layouts.admin')

@section('title', 'Tambah Mata Kuliah')
@section('page-title', 'Tambah Data Mata Kuliah')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.matakuliah.index') }}">Mata Kuliah</a></li>
    <li class="breadcrumb-item active">Tambah</li>
@endsection

@section('content')
    <section class="section">
      <div class="row">
        <div class="col-lg-12">
          <div class="card shadow-sm">
            <div class="card-body">
              <h5 class="card-title">Form Tambah Mata Kuliah</h5>

              <form action="{{ route('admin.matakuliah.store') }}" method="POST">
                @csrf
                <div class="row g-3">
                  <div class="col-md-6">
                    <label for="Kode_mk" class="form-label fw-semibold">Kode MK</label>
                    <div class="input-group has-validation">
                      <span class="input-group-text bg-light"><i class="bi bi-hash"></i></span>
                      <input type="text" class="form-control @error('Kode_mk') is-invalid @enderror" name="Kode_mk" id="Kode_mk" value="{{ old('Kode_mk') }}" placeholder="Contoh: MK001" required>
                      @error('Kode_mk')
                        <div class="invalid-feedback">{{ $message }}</div>
                      @enderror
                    </div>
                  </div>

                  <div class="col-md-6">
                    <label for="Nama_mk" class="form-label fw-semibold">Nama Mata Kuliah</label>
                    <div class="input-group">
                      <span class="input-group-text bg-light"><i class="bi bi-book"></i></span>
                      <input type="text" class="form-control @error('Nama_mk') is-invalid @enderror" name="Nama_mk" id="Nama_mk" value="{{ old('Nama_mk') }}" placeholder="Masukkan Nama Mata Kuliah" required>
                      @error('Nama_mk')
                        <div class="invalid-feedback">{{ $message }}</div>
                      @enderror
                    </div>
                  </div>

                  <div class="col-md-6">
                    <label for="sks" class="form-label fw-semibold">SKS</label>
                    <div class="input-group">
                      <span class="input-group-text bg-light"><i class="bi bi-card-checklist"></i></span>
                      <input type="number" class="form-control @error('sks') is-invalid @enderror" name="sks" id="sks" value="{{ old('sks') }}" placeholder="1 - 6" required min="1" max="6">
                      @error('sks')
                        <div class="invalid-feedback">{{ $message }}</div>
                      @enderror
                    </div>
                  </div>

                  <div class="col-md-6">
                    <label for="semester" class="form-label fw-semibold">Semester</label>
                    <div class="input-group">
                      <span class="input-group-text bg-light"><i class="bi bi-calendar-range"></i></span>
                      <input type="number" class="form-control @error('semester') is-invalid @enderror" name="semester" id="semester" value="{{ old('semester') }}" placeholder="1 - 8" required min="1" max="8">
                      @error('semester')
                        <div class="invalid-feedback">{{ $message }}</div>
                      @enderror
                    </div>
                  </div>
                </div>

                <div class="mt-4 pt-3 border-top d-flex justify-content-end gap-2">
                  <a href="{{ route('admin.matakuliah.index') }}" class="btn btn-light px-4">
                    <i class="bi bi-arrow-left me-1"></i> Batal
                  </a>
                  <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-save me-1"></i> Simpan Data
                  </button>
                </div>
              </form>

            </div>
          </div>
        </div>
      </div>
    </section>
@endsection
