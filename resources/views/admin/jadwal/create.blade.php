@extends('layouts.admin')

@section('title', 'Tambah Jadwal')
@section('page-title', 'Tambah Jadwal Akademik')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.jadwal.index') }}">Jadwal</a></li>
    <li class="breadcrumb-item active">Tambah</li>
@endsection

@section('content')
    <section class="section">
      <div class="row">
        <div class="col-lg-12">
          <div class="card shadow-sm">
            <div class="card-body">
              <h5 class="card-title">Form Tambah Jadwal</h5>

              <form action="{{ route('admin.jadwal.store') }}" method="POST">
                @csrf
                <div class="row g-3">
                  <div class="col-md-6">
                    <label for="hari" class="form-label fw-semibold">Hari</label>
                    <div class="input-group">
                      <span class="input-group-text bg-light"><i class="bi bi-calendar-event"></i></span>
                      <select class="form-select @error('hari') is-invalid @enderror" name="hari" id="hari" required>
                        <option value="">Pilih Hari</option>
                        <option value="Senin">Senin</option>
                        <option value="Selasa">Selasa</option>
                        <option value="Rabu">Rabu</option>
                        <option value="Kamis">Kamis</option>
                        <option value="Jumat">Jumat</option>
                        <option value="Sabtu">Sabtu</option>
                      </select>
                      @error('hari')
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
                            <option value="{{ $mk->Kode_mk }}">{{ $mk->Nama_mk }} ({{ $mk->Kode_mk }})</option>
                        @endforeach
                      </select>
                      @error('Kode_mk')
                        <div class="invalid-feedback">{{ $message }}</div>
                      @enderror
                    </div>
                  </div>

                  <div class="col-md-6">
                    <label for="id_ruang" class="form-label fw-semibold">Ruang</label>
                    <div class="input-group">
                      <span class="input-group-text bg-light"><i class="bi bi-building"></i></span>
                      <select class="form-select @error('id_ruang') is-invalid @enderror" name="id_ruang" id="id_ruang" required>
                        <option value="">Pilih Ruang</option>
                        @foreach($ruang as $r)
                            <option value="{{ $r->id_ruang }}">{{ $r->nama_ruang }}</option>
                        @endforeach
                      </select>
                      @error('id_ruang')
                        <div class="invalid-feedback">{{ $message }}</div>
                      @enderror
                    </div>
                  </div>

                  <div class="col-md-6">
                    <label for="id_Gol" class="form-label fw-semibold">Golongan/Kelas</label>
                    <div class="input-group">
                      <span class="input-group-text bg-light"><i class="bi bi-layers"></i></span>
                      <select class="form-select @error('id_Gol') is-invalid @enderror" name="id_Gol" id="id_Gol" required>
                        <option value="">Pilih Golongan</option>
                        @foreach($golongan as $g)
                            <option value="{{ $g->id_Gol }}">{{ $g->nama_Gol }}</option>
                        @endforeach
                      </select>
                      @error('id_Gol')
                        <div class="invalid-feedback">{{ $message }}</div>
                      @enderror
                    </div>
                  </div>
                </div>

                <div class="mt-4 pt-3 border-top d-flex justify-content-end gap-2">
                  <a href="{{ route('admin.jadwal.index') }}" class="btn btn-light px-4">
                    <i class="bi bi-arrow-left me-1"></i> Batal
                  </a>
                  <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-save me-1"></i> Simpan Jadwal
                  </button>
                </div>
              </form>

            </div>
          </div>
        </div>
      </div>
    </section>
@endsection
