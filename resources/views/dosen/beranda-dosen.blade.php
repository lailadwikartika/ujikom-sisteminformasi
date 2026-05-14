@extends('layouts.dosen')

@section('title', 'Dashboard Dosen')
@section('page-title', 'Dashboard')

@section('breadcrumb')
    <li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')
<section class="section dashboard">
  <div class="row">

    <!-- Welcome Card -->
    <div class="col-12">
      <div class="card info-card welcome-card shadow-sm border-0" style="background: linear-gradient(45deg, #198754, #20c997); color: white; border-radius: 15px;">
        <div class="card-body p-4">
          <div class="d-flex align-items-center">
            <div class="avatar-circle bg-white text-success me-4 shadow-sm" style="width: 80px; height: 80px; font-size: 30px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold;">
              {{ strtoupper(substr($dosen->Nama ?? Auth::user()->name, 0, 1)) }}
            </div>
            <div>
              <h3 class="fw-bold mb-1">Selamat Datang, {{ $dosen->Nama ?? Auth::user()->name }}!</h3>
              <p class="mb-0 opacity-75">NIP: {{ $dosen->NIP ?? '-' }} | Dosen Pengampu</p>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Stats Cards -->
    <div class="col-xxl-6 col-md-6">
      <div class="card info-card sales-card shadow-sm border-0">
        <div class="card-body">
          <h5 class="card-title">Mata Kuliah <span>| Diampu</span></h5>
          <div class="d-flex align-items-center">
            <div class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-success-light text-success">
              <i class="bi bi-book"></i>
            </div>
            <div class="ps-3">
              <h6>{{ $totalMatakuliah }}</h6>
              <span class="text-muted small pt-2">MK Aktif Semester Ini</span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-xxl-6 col-md-6">
      <div class="card info-card revenue-card shadow-sm border-0">
        <div class="card-body">
          <h5 class="card-title">Total Mahasiswa <span>| Terbimbing</span></h5>
          <div class="d-flex align-items-center">
            <div class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-info-light text-info">
              <i class="bi bi-people"></i>
            </div>
            <div class="ps-3">
              <h6>{{ $totalMahasiswa }}</h6>
              <span class="text-muted small pt-2">Mahasiswa di Semua Kelas</span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Today's Teaching Schedule -->
    <div class="col-12">
      <div class="card shadow-sm border-0">
        <div class="card-body">
          <h5 class="card-title">Jadwal Mengajar Hari Ini <span>| {{ date('d M Y') }}</span></h5>
          @php
            $today = date('l'); 
            $days = ['Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu', 'Sunday' => 'Minggu'];
            $todayIndo = $days[$today] ?? $today;
            
            $takenMkIds = \App\Models\Pengampu::where('NIP', $dosen->NIP)->pluck('Kode_mk')->toArray();
            $jadwalHariIni = \App\Models\JadwalAkademik::with(['matakuliah', 'ruang', 'golongan'])
                ->whereIn('Kode_mk', $takenMkIds)
                ->where('hari', $todayIndo)
                ->get();
          @endphp

          @if($jadwalHariIni->count() > 0)
            <div class="table-responsive">
              <table class="table table-hover align-middle">
                <thead class="table-light">
                  <tr>
                    <th>Mata Kuliah</th>
                    <th>Ruang</th>
                    <th class="text-center">Golongan/Kelas</th>
                    <th class="text-center">Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($jadwalHariIni as $j)
                    <tr>
                      <td>
                        <div class="fw-bold text-dark">{{ $j->matakuliah->Nama_mk }}</div>
                        <small class="text-muted">Kode: {{ $j->Kode_mk }}</small>
                      </td>
                      <td>
                        <div class="d-flex align-items-center">
                          <i class="bi bi-geo-alt text-danger me-2"></i>
                          <span>{{ $j->ruang->nama_ruang }}</span>
                        </div>
                      </td>
                      <td class="text-center">
                        <span class="badge bg-secondary-light text-secondary">{{ $j->golongan->nama_Gol }}</span>
                      </td>
                      <td class="text-center">
                        <a href="{{ route('dosen.presensi.manage', $j->Kode_mk) }}" class="btn btn-success btn-sm rounded-pill px-3">
                            <i class="bi bi-card-checklist me-1"></i> Presensi
                        </a>
                      </td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          @else
            <div class="text-center py-5">
              <div class="mb-3">
                <i class="bi bi-calendar-check text-muted" style="font-size: 3rem;"></i>
              </div>
              <p class="text-muted">Tidak ada jadwal mengajar untuk hari ini ({{ $todayIndo }}).</p>
            </div>
          @endif
        </div>
      </div>
    </div>

  </div>
</section>

<style>
  .bg-success-light { background-color: rgba(25, 135, 84, 0.1); }
  .bg-info-light { background-color: rgba(13, 202, 240, 0.1); }
  .bg-secondary-light { background-color: rgba(108, 117, 125, 0.1); }
  .info-card h6 {
    font-size: 28px;
    color: #012970;
    font-weight: 700;
    margin: 0;
    padding: 0;
  }
  .card-icon {
    font-size: 32px;
    line-height: 0;
    width: 64px;
    height: 64px;
    flex-shrink: 0;
    flex-grow: 0;
  }
</style>
@endsection