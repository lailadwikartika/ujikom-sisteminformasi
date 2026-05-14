@extends('layouts.admin')

@section('title', 'Edit Mahasiswa')
@section('page-title', 'Edit Data Mahasiswa')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.mahasiswa.index') }}">Mahasiswa</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@section('content')
    <section class="section">
      <div class="row">
        <div class="col-lg-12">
          <div class="card shadow-sm">
            <div class="card-body">
              <h5 class="card-title">Form Edit Mahasiswa</h5>

              <form action="{{ route('admin.mahasiswa.update', $mahasiswa->NIM) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row g-3">
                  <div class="col-md-6">
                    <label for="NIM" class="form-label fw-semibold">NIM</label>
                    <div class="input-group">
                      <span class="input-group-text bg-light"><i class="bi bi-card-text"></i></span>
                      <input type="text" class="form-control" name="NIM" id="NIM" value="{{ $mahasiswa->NIM }}" readonly disabled>
                      <small class="text-muted d-block w-100">NIM tidak dapat diubah.</small>
                    </div>
                  </div>

                  <div class="col-md-6">
                    <label for="Nama" class="form-label fw-semibold">Nama Lengkap</label>
                    <div class="input-group">
                      <span class="input-group-text bg-light"><i class="bi bi-person"></i></span>
                      <input type="text" class="form-control @error('Nama') is-invalid @enderror" name="Nama" id="Nama" value="{{ old('Nama', $mahasiswa->Nama) }}" required>
                      @error('Nama')
                        <div class="invalid-feedback">{{ $message }}</div>
                      @enderror
                    </div>
                  </div>

                  <div class="col-md-6">
                    <label for="email" class="form-label fw-semibold">Email</label>
                    <div class="input-group">
                      <span class="input-group-text bg-light"><i class="bi bi-envelope"></i></span>
                      <input type="email" class="form-control @error('email') is-invalid @enderror" name="email" id="email" value="{{ old('email', $mahasiswa->user->email ?? '') }}" required>
                      @error('email')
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
                            <option value="{{ $g->id_Gol }}" {{ old('id_Gol', $mahasiswa->id_Gol) == $g->id_Gol ? 'selected' : '' }}>{{ $g->nama_Gol }}</option>
                        @endforeach
                      </select>
                      @error('id_Gol')
                        <div class="invalid-feedback">{{ $message }}</div>
                      @enderror
                    </div>
                  </div>

                  <div class="col-md-6">
                    <label for="Semester" class="form-label fw-semibold">Semester</label>
                    <div class="input-group">
                      <span class="input-group-text bg-light"><i class="bi bi-calendar-range"></i></span>
                      <input type="number" class="form-control @error('Semester') is-invalid @enderror" name="Semester" id="Semester" value="{{ old('Semester', $mahasiswa->Semester) }}" required>
                      @error('Semester')
                        <div class="invalid-feedback">{{ $message }}</div>
                      @enderror
                    </div>
                  </div>

                  <div class="col-md-6">
                    <label for="Nohp" class="form-label fw-semibold">No. HP</label>
                    <div class="input-group">
                      <span class="input-group-text bg-light"><i class="bi bi-phone"></i></span>
                      <input type="text" class="form-control @error('Nohp') is-invalid @enderror" name="Nohp" id="Nohp" value="{{ old('Nohp', $mahasiswa->Nohp) }}" required>
                      @error('Nohp')
                        <div class="invalid-feedback">{{ $message }}</div>
                      @enderror
                    </div>
                  </div>

                  <div class="col-12">
                    <label for="Alamat" class="form-label fw-semibold">Alamat</label>
                    <div class="input-group">
                      <span class="input-group-text bg-light"><i class="bi bi-geo-alt"></i></span>
                      <textarea class="form-control @error('Alamat') is-invalid @enderror" name="Alamat" id="Alamat" style="height: 100px" required>{{ old('Alamat', $mahasiswa->Alamat) }}</textarea>
                      @error('Alamat')
                        <div class="invalid-feedback">{{ $message }}</div>
                      @enderror
                    </div>
                  </div>
                </div>

                <div class="mt-4 pt-3 border-top d-flex justify-content-end gap-2">
                  <a href="{{ route('admin.mahasiswa.index') }}" class="btn btn-light px-4">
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
