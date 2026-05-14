@extends('layouts.admin')

@section('title', 'Edit Jadwal')
@section('page-title', 'Edit Jadwal Akademik')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.jadwal.index') }}">Jadwal</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@section('content')
    <section class="section">
      <div class="row">
        <div class="col-lg-12">
          <div class="card shadow-sm">
            <div class="card-body">
              <h5 class="card-title">Form Edit Jadwal</h5>

              <form action="{{ route('admin.jadwal.update', $jadwal->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row g-3">
                  <div class="col-md-6">
                    <label for="hari" class="form-label fw-semibold">Hari</label>
                    <div class="input-group">
                      <span class="input-group-text bg-light"><i class="bi bi-calendar-event"></i></span>
                      <select class="form-select @error('hari') is-invalid @enderror" name="hari" id="hari" required>
                        <option value="Senin" {{ $jadwal->hari == 'Senin' ? 'selected' : '' }}>Senin</option>
                        <option value="Selasa" {{ $jadwal->hari == 'Selasa' ? 'selected' : '' }}>Selasa</option>
                        <option value="Rabu" {{ $jadwal->hari == 'Rabu' ? 'selected' : '' }}>Rabu</option>
                        <option value="Kamis" {{ $jadwal->hari == 'Kamis' ? 'selected' : '' }}>Kamis</option>
                        <option value="Jumat" {{ $jadwal->hari == 'Jumat' ? 'selected' : '' }}>Jumat</option>
                        <option value="Sabtu" {{ $jadwal->hari == 'Sabtu' ? 'selected' : '' }}>Sabtu</option>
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
                        @foreach($matakuliah as $mk)
                            <option value="{{ $mk->Kode_mk }}" {{ $jadwal->Kode_mk == $mk->Kode_mk ? 'selected' : '' }}>{{ $mk->Nama_mk }} ({{ $mk->Kode_mk }})</option>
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
                        @foreach($ruang as $r)
                            <option value="{{ $r->id_ruang }}" {{ $jadwal->id_ruang == $r->id_ruang ? 'selected' : '' }}>{{ $r->nama_ruang }}</option>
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
                        @foreach($golongan as $g)
                            <option value="{{ $g->id_Gol }}" {{ $jadwal->id_Gol == $g->id_Gol ? 'selected' : '' }}>{{ $g->nama_Gol }}</option>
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
                  <button type="submit" class="btn btn-warning px-4">
                    <i class="bi bi-save me-1"></i> Perbarui Jadwal
                  </button>
                </div>
              </form>

            </div>
          </div>
        </div>
      </div>
    </section>
@endsection
