@extends('layouts.mahasiswa')

@section('title', 'Dashboard Mahasiswa')
@section('page-title', 'Dashboard')

@section('breadcrumb')
    <li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')
<section class="section dashboard">
  <div class="row">

    <!-- Left side columns -->
    <div class="col-lg-8">
      <div class="row">

        <!-- Welcome Card -->
        <div class="col-12">
          <div class="card info-card welcome-card shadow-sm border-0" style="background: linear-gradient(45deg, #4154f1, #6b79f3); color: white; border-radius: 15px;">
            <div class="card-body p-4">
              <div class="d-flex align-items-center">
                <div class="avatar-circle bg-white text-primary me-4 shadow-sm" style="width: 80px; height: 80px; font-size: 30px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold;">
                  {{ strtoupper(substr($mahasiswa->Nama ?? Auth::user()->name, 0, 1)) }}
                </div>
                <div>
                  <h3 class="fw-bold mb-1">Selamat Datang, {{ $mahasiswa->Nama ?? Auth::user()->name }}!</h3>
                  <p class="mb-0 opacity-75">NIM: {{ $mahasiswa->NIM ?? '-' }} | Semester {{ $mahasiswa->Semester ?? '-' }}</p>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Academic Stats -->
        <div class="col-xxl-4 col-md-6">
          <div class="card info-card sales-card shadow-sm border-0">
            <div class="card-body">
              <h5 class="card-title">Mata Kuliah <span>| Aktif</span></h5>
              <div class="d-flex align-items-center">
                <div class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-primary-light text-primary">
                  <i class="bi bi-book"></i>
                </div>
                <div class="ps-3">
                  <h6>{{ \App\Models\KRS::where('NIM', $mahasiswa->NIM)->count() }}</h6>
                  <span class="text-muted small pt-2">MK Terdaftar</span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-xxl-4 col-md-6">
          <div class="card info-card revenue-card shadow-sm border-0">
            <div class="card-body">
              <h5 class="card-title">Total SKS <span>| Semester Ini</span></h5>
              <div class="d-flex align-items-center">
                <div class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-success-light text-success">
                  <i class="bi bi-journal-check"></i>
                </div>
                <div class="ps-3">
                  @php
                    $totalSks = \App\Models\KRS::where('NIM', $mahasiswa->NIM)
                        ->join('matakuliah', 'krs.Kode_mk', '=', 'matakuliah.Kode_mk')
                        ->sum('matakuliah.sks');
                  @endphp
                  <h6>{{ $totalSks }}</h6>
                  <span class="text-muted small pt-2">SKS Diambil</span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-xxl-4 col-xl-12">
          <div class="card info-card customers-card shadow-sm border-0">
            <div class="card-body">
              <h5 class="card-title">Kehadiran <span>| Rata-rata</span></h5>
              <div class="d-flex align-items-center">
                <div class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-warning-light text-warning">
                  <i class="bi bi-person-check"></i>
                </div>
                <div class="ps-3">
                  @php
                    $totalHadir = \App\Models\PresensiAkademik::where('NIM', $mahasiswa->NIM)->where('status_kehadiran', 'Hadir')->count();
                    $totalPertemuan = \App\Models\PresensiAkademik::where('NIM', $mahasiswa->NIM)->count();
                    $persentase = $totalPertemuan > 0 ? round(($totalHadir / $totalPertemuan) * 100) : 0;
                  @endphp
                  <h6>{{ $persentase }}%</h6>
                  <span class="text-muted small pt-2">Tingkat Kehadiran</span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Latest Activities -->
        <div class="col-12">
          <div class="card shadow-sm border-0">
            <div class="card-body">
              <h5 class="card-title">Jadwal Kuliah Hari Ini <span>| {{ date('d M Y') }}</span></h5>
              @php
                $today = date('l'); 
                $days = ['Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu', 'Sunday' => 'Minggu'];
                $todayIndo = $days[$today] ?? $today;
                
                $takenMkIds = \App\Models\KRS::where('NIM', $mahasiswa->NIM)->pluck('Kode_mk')->toArray();
                $jadwalHariIni = \App\Models\JadwalAkademik::with(['matakuliah', 'ruang'])
                    ->whereIn('Kode_mk', $takenMkIds)
                    ->where('id_Gol', $mahasiswa->id_Gol)
                    ->where('hari', $todayIndo)
                    ->get();
              @endphp

              @if($jadwalHariIni->count() > 0)
                <div class="list-group list-group-flush">
                  @foreach($jadwalHariIni as $j)
                    <div class="list-group-item d-flex justify-content-between align-items-center py-3 px-0 border-bottom">
                      <div class="d-flex align-items-center">
                        <div class="bg-primary-light text-primary rounded p-2 me-3">
                          <i class="bi bi-clock"></i>
                        </div>
                        <div>
                          <h6 class="mb-0 fw-bold">{{ $j->matakuliah->Nama_mk }}</h6>
                          <small class="text-muted"><i class="bi bi-geo-alt me-1"></i> {{ $j->ruang->nama_ruang }}</small>
                        </div>
                      </div>
                      <span class="badge bg-primary-light text-primary border border-primary-subtle rounded-pill px-3">Aktif</span>
                    </div>
                  @endforeach
                </div>
              @else
                <div class="text-center py-5">
                  <div class="mb-3">
                    <i class="bi bi-calendar-x text-muted" style="font-size: 3rem;"></i>
                  </div>
                  <p class="text-muted">Tidak ada jadwal kuliah untuk hari ini ({{ $todayIndo }}).</p>
                  <a href="{{ route('mahasiswa.jadwal') }}" class="btn btn-sm btn-outline-primary rounded-pill">Lihat Semua Jadwal</a>
                </div>
              @endif
            </div>
          </div>
        </div>

      </div>
    </div><!-- End Left side columns -->

    <!-- Right side columns -->
    <div class="col-lg-4">
      <!-- Profile Summary -->
      <div class="card shadow-sm border-0 overflow-hidden" style="border-radius: 15px;">
        <div class="card-header bg-white border-0 pt-4 pb-0">
          <h5 class="card-title m-0">Profil Singkat</h5>
        </div>
        <div class="card-body text-center pt-0">
          <div class="avatar-circle mx-auto my-4 bg-light text-primary border border-primary-subtle shadow-sm" style="width: 100px; height: 100px; font-size: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold;">
            {{ strtoupper(substr($mahasiswa->Nama ?? Auth::user()->name, 0, 1)) }}
          </div>
          <h5 class="fw-bold mb-1">{{ $mahasiswa->Nama ?? Auth::user()->name }}</h5>
          <p class="text-muted mb-3">NIM: {{ $mahasiswa->NIM ?? '-' }}</p>
          
          <div class="row g-2 mb-4">
            <div class="col-6">
                <div class="p-3 bg-light rounded-3">
                    <small class="text-muted d-block mb-1">Kelas</small>
                    <span class="fw-bold text-dark">{{ $mahasiswa->golongan->nama_Gol ?? '-' }}</span>
                </div>
            </div>
            <div class="col-6">
                <div class="p-3 bg-light rounded-3">
                    <small class="text-muted d-block mb-1">Semester</small>
                    <span class="fw-bold text-dark">{{ $mahasiswa->Semester ?? '-' }}</span>
                </div>
            </div>
          </div>
          
          <div class="d-grid gap-2">
            <a href="{{ route('mahasiswa.profile') }}" class="btn btn-primary rounded-pill shadow-sm">
                <i class="bi bi-person me-1"></i> Edit Profil
            </a>
          </div>
        </div>
      </div>

      <!-- Quick Action -->
      <div class="card shadow-sm border-0 mt-3">
        <div class="card-body">
            <h5 class="card-title">Aksi Cepat</h5>
            <div class="d-grid gap-2">
                <a href="{{ route('mahasiswa.presensi.index') }}" class="btn btn-outline-success text-start px-3 py-2 rounded-3">
                    <i class="bi bi-qr-code-scan me-2"></i> Lakukan Presensi
                </a>
                <a href="{{ route('mahasiswa.krs.index') }}" class="btn btn-outline-info text-start px-3 py-2 rounded-3">
                    <i class="bi bi-journal-plus me-2"></i> Isi KRS Baru
                </a>
            </div>
        </div>
      </div>
    </div><!-- End Right side columns -->

  </div>
</section>

<style>
  .bg-primary-light { background-color: rgba(65, 84, 241, 0.1); }
  .bg-success-light { background-color: rgba(46, 202, 106, 0.1); }
  .bg-warning-light { background-color: rgba(255, 119, 29, 0.1); }
  .bg-info-light { background-color: rgba(1, 202, 240, 0.1); }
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