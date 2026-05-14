@extends('layouts.admin')

@section('title', 'Admin Dashboard')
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

        <!-- Stats Cards -->
        <div class="col-xxl-4 col-md-6">
          <div class="card info-card sales-card shadow-sm border-0">
            <div class="card-body">
              <h5 class="card-title">Mahasiswa <span>| Total</span></h5>
              <div class="d-flex align-items-center">
                <div class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-primary-light text-primary">
                  <i class="bi bi-people"></i>
                </div>
                <div class="ps-3">
                  <h6>{{ $countMahasiswa }}</h6>
                  <span class="text-muted small pt-2 ps-1">Mahasiswa Aktif</span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-xxl-4 col-md-6">
          <div class="card info-card revenue-card shadow-sm border-0">
            <div class="card-body">
              <h5 class="card-title">Dosen <span>| Total</span></h5>
              <div class="d-flex align-items-center">
                <div class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-success-light text-success">
                  <i class="bi bi-person-badge"></i>
                </div>
                <div class="ps-3">
                  <h6>{{ $countDosen }}</h6>
                  <span class="text-muted small pt-2 ps-1">Tenaga Pengajar</span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-xxl-4 col-md-6">
          <div class="card info-card customers-card shadow-sm border-0">
            <div class="card-body">
              <h5 class="card-title">Mata Kuliah <span>| Total</span></h5>
              <div class="d-flex align-items-center">
                <div class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-warning-light text-warning">
                  <i class="bi bi-book"></i>
                </div>
                <div class="ps-3">
                  <h6>{{ $countMatakuliah }}</h6>
                  <span class="text-muted small pt-2 ps-1">MK Aktif</span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-xxl-6 col-md-6">
          <div class="card info-card shadow-sm border-0">
            <div class="card-body">
              <h5 class="card-title">Kelas <span>| Total</span></h5>
              <div class="d-flex align-items-center">
                <div class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-info-light text-info">
                  <i class="bi bi-layers"></i>
                </div>
                <div class="ps-3">
                  <h6>{{ $countGolongan }}</h6>
                  <span class="text-muted small pt-2 ps-1">Golongan/Kelas</span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-xxl-6 col-md-6">
          <div class="card info-card shadow-sm border-0">
            <div class="card-body">
              <h5 class="card-title">Ruangan <span>| Total</span></h5>
              <div class="d-flex align-items-center">
                <div class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-danger-light text-danger">
                  <i class="bi bi-building"></i>
                </div>
                <div class="ps-3">
                  <h6>{{ $countRuang }}</h6>
                  <span class="text-muted small pt-2 ps-1">Gedung/Ruang</span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Reports -->
        <div class="col-12">
          <div class="card shadow-sm border-0">
            <div class="card-body">
              <h5 class="card-title">Statistik Akademik <span>/ Mingguan</span></h5>
              <div id="reportsChart"></div>
              <script>
                document.addEventListener("DOMContentLoaded", () => {
                  new ApexCharts(document.querySelector("#reportsChart"), {
                    series: [{
                      name: 'Presensi',
                      data: [31, 40, 28, 51, 42, 82, 56],
                    }, {
                      name: 'KRS Baru',
                      data: [11, 32, 45, 32, 34, 52, 41]
                    }],
                    chart: {
                      height: 350,
                      type: 'area',
                      toolbar: { show: false },
                    },
                    markers: { size: 4 },
                    colors: ['#4154f1', '#2eca6a'],
                    fill: {
                      type: "gradient",
                      gradient: {
                        shadeIntensity: 1,
                        opacityFrom: 0.3,
                        opacityTo: 0.4,
                        stops: [0, 90, 100]
                      }
                    },
                    dataLabels: { enabled: false },
                    stroke: { curve: 'smooth', width: 2 },
                    xaxis: {
                      type: 'datetime',
                      categories: ["2024-05-19T00:00:00.000Z", "2024-05-20T01:30:00.000Z", "2024-05-21T02:30:00.000Z", "2024-05-22T03:30:00.000Z", "2024-05-23T04:30:00.000Z", "2024-05-24T05:30:00.000Z", "2024-05-25T06:30:00.000Z"]
                    },
                    tooltip: { x: { format: 'dd/MM/yy HH:mm' } }
                  }).render();
                });
              </script>
            </div>
          </div>
        </div>

      </div>
    </div><!-- End Left side columns -->

    <!-- Right side columns -->
    <div class="col-lg-4">

      <!-- Recent Activity -->
      <div class="card shadow-sm border-0">
        <div class="card-body">
          <h5 class="card-title">Aktivitas Sistem <span>| Hari Ini</span></h5>
          <div class="activity">
            <div class="activity-item d-flex">
              <div class="activite-label">32 min</div>
              <i class='bi bi-circle-fill activity-badge text-success align-self-start'></i>
              <div class="activity-content">
                Dosen <a href="#" class="fw-bold text-dark">Budi</a> melakukan presensi kelas
              </div>
            </div>
            <div class="activity-item d-flex">
              <div class="activite-label">56 min</div>
              <i class='bi bi-circle-fill activity-badge text-danger align-self-start'></i>
              <div class="activity-content">
                12 Mahasiswa belum mengisi KRS
              </div>
            </div>
            <div class="activity-item d-flex">
              <div class="activite-label">2 hrs</div>
              <i class='bi bi-circle-fill activity-badge text-primary align-self-start'></i>
              <div class="activity-content">
                Jadwal baru ditambahkan oleh Admin
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Quick Links -->
      <div class="card shadow-sm border-0">
        <div class="card-body pb-0">
          <h5 class="card-title">Menu Cepat <span>| Pintasan</span></h5>
          <div class="d-grid gap-2 mb-4">
              <a href="{{ route('admin.mahasiswa.create') }}" class="btn btn-outline-primary text-start px-3 py-2 rounded-3">
                  <i class="bi bi-person-plus me-2"></i> Tambah Mahasiswa
              </a>
              <a href="{{ route('admin.jadwal.index') }}" class="btn btn-outline-success text-start px-3 py-2 rounded-3">
                  <i class="bi bi-calendar-plus me-2"></i> Kelola Jadwal
              </a>
              <a href="{{ route('admin.laporan.presensi') }}" class="btn btn-outline-info text-start px-3 py-2 rounded-3">
                  <i class="bi bi-file-earmark-text me-2"></i> Laporan Presensi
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
  .bg-danger-light { background-color: rgba(220, 53, 69, 0.1); }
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
  .activity { font-size: 14px; }
  .activity-item { margin-bottom: 15px; }
  .activite-label { width: 64px; color: #888; flex-shrink: 0; }
  .activity-badge { font-size: 10px; margin: 7px 10px 0 10px; flex-shrink: 0; }
</style>
@endsection