@extends('layouts.admin')

@section('title', 'Edit Mata Kuliah')
@section('page-title', 'Edit Data Mata Kuliah')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.matakuliah.index') }}">Mata Kuliah</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@section('content')
    <section class="section">
      <div class="row">
        <div class="col-lg-12">
          <div class="card shadow-sm">
            <div class="card-body">
              <h5 class="card-title">Form Edit Mata Kuliah</h5>

              <form action="{{ route('admin.matakuliah.update', $mk->Kode_mk) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row g-3">
                  <div class="col-md-6">
                    <label for="Kode_mk" class="form-label fw-semibold">Kode MK</label>
                    <div class="input-group">
                      <span class="input-group-text bg-light"><i class="bi bi-hash"></i></span>
                      <input type="text" class="form-control" name="Kode_mk" id="Kode_mk" value="{{ $mk->Kode_mk }}" readonly disabled>
                    </div>
                    <small class="text-muted">Kode MK tidak dapat diubah.</small>
                  </div>

                  <div class="col-md-6">
                    <label for="Nama_mk" class="form-label fw-semibold">Nama Mata Kuliah</label>
                    <div class="input-group">
                      <span class="input-group-text bg-light"><i class="bi bi-book"></i></span>
                      <input type="text" class="form-control @error('Nama_mk') is-invalid @enderror" name="Nama_mk" id="Nama_mk" value="{{ old('Nama_mk', $mk->Nama_mk) }}" required>
                      @error('Nama_mk')
                        <div class="invalid-feedback">{{ $message }}</div>
                      @enderror
                    </div>
                  </div>

                  <div class="col-md-6">
                    <label for="sks" class="form-label fw-semibold">SKS</label>
                    <div class="input-group">
                      <span class="input-group-text bg-light"><i class="bi bi-card-checklist"></i></span>
                      <input type="number" class="form-control @error('sks') is-invalid @enderror" name="sks" id="sks" value="{{ old('sks', $mk->sks) }}" required min="1" max="6">
                      @error('sks')
                        <div class="invalid-feedback">{{ $message }}</div>
                      @enderror
                    </div>
                  </div>

                  <div class="col-md-6">
                    <label for="semester" class="form-label fw-semibold">Semester</label>
                    <div class="input-group">
                      <span class="input-group-text bg-light"><i class="bi bi-calendar-range"></i></span>
                      <input type="number" class="form-control @error('semester') is-invalid @enderror" name="semester" id="semester" value="{{ old('semester', $mk->semester) }}" required min="1" max="8">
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
                  <button type="submit" class="btn btn-warning px-4">
                    <i class="bi bi-save me-1"></i> Perbarui Data
                  </button>
                </div>
              </form>

            </div>
          </div>
        </div>
      </div>
    </section>
@endsection
