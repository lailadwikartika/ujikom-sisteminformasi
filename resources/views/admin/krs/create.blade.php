@extends('layouts.admin')

@section('title', 'Tambah KRS')
@section('page-title', 'Tambah KRS Mahasiswa')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.krs.index') }}">KRS</a></li>
    <li class="breadcrumb-item active">Tambah</li>
@endsection

@section('content')
    <section class="section">
      <div class="row">
        <div class="col-lg-12">
          <div class="card shadow-sm">
            <div class="card-body">
              <h5 class="card-title">Form Tambah KRS</h5>

              <form action="{{ route('admin.krs.store') }}" method="POST">
                @csrf
                <div class="row g-3">
                  <div class="col-md-6">
                    <label for="NIM" class="form-label fw-semibold">Mahasiswa</label>
                    <div class="input-group">
                      <span class="input-group-text bg-light"><i class="bi bi-person"></i></span>
                      <select class="form-select @error('NIM') is-invalid @enderror" name="NIM" id="NIM" required>
                        <option value="">Pilih Mahasiswa</option>
                        @foreach($mahasiswa as $m)
                            <option value="{{ $m->NIM }}">{{ $m->Nama }} ({{ $m->NIM }})</option>
                        @endforeach
                      </select>
                      @error('NIM')
                        <div class="invalid-feedback">{{ $message }}</div>
                      @enderror
                    </div>
                  </div>

                  <div class="col-md-6">
                    <label for="Kode_mk" class="form-label fw-semibold">Mata Kuliah</label>
                    <div class="input-group">
                      <span class="input-group-text bg-light"><i class="bi bi-book"></i></span>
                      <select class="form-select @error('Kode_mk') is-invalid @enderror" name="Kode_mk" id="Kode_mk" required>
                        <option value="">Pilih Mata Kuliah</option>
                        @foreach($matakuliah as $mk)
                            <option value="{{ $mk->Kode_mk }}">{{ $mk->Nama_mk }} ({{ $mk->Kode_mk }}) - {{ $mk->sks }} SKS</option>
                        @endforeach
                      </select>
                      @error('Kode_mk')
                        <div class="invalid-feedback">{{ $message }}</div>
                      @enderror
                    </div>
                  </div>
                </div>

                <div class="mt-4 pt-3 border-top d-flex justify-content-end gap-2">
                  <a href="{{ route('admin.krs.index') }}" class="btn btn-light px-4">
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
