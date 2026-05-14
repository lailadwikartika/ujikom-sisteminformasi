@extends('layouts.mahasiswa')

@section('title', 'Lakukan Presensi')
@section('page-title', 'Presensi Kehadiran Kuliah')

@section('breadcrumb')
    <li class="breadcrumb-item active">Lakukan Presensi</li>
@endsection

@section('content')
<section class="section">
  <div class="row justify-content-center">
    <div class="col-lg-8">
      <div class="card shadow-sm border-0">
        <div class="card-body p-4">
          <div class="text-center mb-4">
            <div class="bg-primary-light text-primary rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3 shadow-sm" style="width: 80px; height: 80px; font-size: 35px;">
              <i class="bi bi-qr-code-scan"></i>
            </div>
            <h4 class="fw-bold text-dark">Konfirmasi Kehadiran</h4>
            <p class="text-muted">Silahkan pilih mata kuliah yang sedang berlangsung hari ini untuk mencatat kehadiran Anda.</p>
          </div>

          <form action="{{ route('mahasiswa.presensi.store') }}" method="POST">
            @csrf
            <div class="mb-4">
              <label for="Kode_mk" class="form-label fw-semibold">Pilih Mata Kuliah</label>
              <div class="input-group input-group-lg">
                <span class="input-group-text bg-light border-end-0 text-primary"><i class="bi bi-book"></i></span>
                <select class="form-select border-start-0 ps-0" name="Kode_mk" id="Kode_mk" required style="font-size: 1rem;">
                  <option value="">-- Pilih Mata Kuliah --</option>
                  @foreach($matakuliah as $mk)
                    <option value="{{ $mk->Kode_mk }}">{{ $mk->Nama_mk }} ({{ $mk->Kode_mk }})</option>
                  @endforeach
                </select>
              </div>
            </div>

            <div class="p-3 rounded-3 bg-light border border-primary-subtle mb-4">
                <div class="d-flex align-items-center">
                    <i class="bi bi-info-circle-fill text-primary me-2" style="font-size: 1.2rem;"></i>
                    <p class="mb-0 small text-dark">
                        Dengan menekan tombol di bawah, Anda menyatakan hadir pada perkuliahan hari ini, <strong>{{ date('d M Y') }}</strong>.
                    </p>
                </div>
            </div>

            <div class="d-grid">
              <button type="submit" class="btn btn-primary btn-lg rounded-pill shadow-sm py-3">
                <i class="bi bi-check2-circle me-2"></i> Kirim Presensi Sekarang
              </button>
            </div>
          </form>

          <div class="text-center mt-4">
            <a href="{{ route('mahasiswa.presensi.history') }}" class="text-decoration-none text-muted small">
                <i class="bi bi-clock-history me-1"></i> Lihat Riwayat Kehadiran Saya
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<style>
  .bg-primary-light { background-color: rgba(65, 84, 241, 0.1); }
</style>
@endsection
