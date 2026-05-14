<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>@yield('title') - Sistem Informasi Akademik</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="{{ asset('assets/img/favicon.png') }}" rel="icon">
  <link href="{{ asset('assets/img/apple-touch-icon.png') }}" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.gstatic.com" rel="preconnect">
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/boxicons/css/boxicons.min.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/quill/quill.snow.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/quill/quill.bubble.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/remixicon/remixicon.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/simple-datatables/style.css') }}" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">
</head>

<body>

  <!-- ======= Header ======= -->
  <header id="header" class="header fixed-top d-flex align-items-center">

    <div class="d-flex align-items-center justify-content-between">
      <a href="{{ route('admin.dashboard') }}" class="logo d-flex align-items-center">
        <span class="d-none d-lg-block">Sistem Informasi Akademik</span>
      </a>
      <i class="bi bi-list toggle-sidebar-btn"></i>
    </div><!-- End Logo -->

    <nav class="header-nav ms-auto">
      <ul class="d-flex align-items-center">

        <li class="nav-item dropdown pe-3">

          <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
            <img src="{{ asset('assets/img/profile-img.jpg') }}" alt="Profile" class="rounded-circle">
            <span class="d-none d-md-block dropdown-toggle ps-2">{{ Auth::user()->name }}</span>
          </a><!-- End Profile Iamge Icon -->

          <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
            <li class="dropdown-header">
              <h6>{{ Auth::user()->name }}</h6>
              <span>{{ ucfirst(Auth::user()->role) }}</span>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>

            <li>
              <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="dropdown-item d-flex align-items-center" style="border: none; background: none; width: 100%;">
                  <i class="bi bi-box-arrow-right"></i>
                  <span>Sign Out</span>
                </button>
              </form>
            </li>

          </ul><!-- End Profile Dropdown Items -->
        </li><!-- End Profile Nav -->

      </ul>
    </nav><!-- End Icons Navigation -->

  </header><!-- End Header -->

  <!-- ======= Sidebar ======= -->
  <aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">

      <li class="nav-item">
        <a class="nav-link {{ request()->is('admin/dashboard') ? '' : 'collapsed' }}" href="{{ route('admin.dashboard') }}">
          <i class="bi bi-grid"></i>
          <span>Dashboard</span>
        </a>
      </li>

      <li class="nav-heading">Master Data</li>

      <li class="nav-item">
        <a class="nav-link {{ request()->is('admin/mahasiswa*') ? '' : 'collapsed' }}" href="{{ route('admin.mahasiswa.index') }}">
          <i class="bi bi-people"></i>
          <span>Data Mahasiswa</span>
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link {{ request()->is('admin/dosen*') ? '' : 'collapsed' }}" href="{{ route('admin.dosen.index') }}">
          <i class="bi bi-person-badge"></i>
          <span>Data Dosen</span>
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link {{ request()->is('admin/matakuliah*') ? '' : 'collapsed' }}" href="{{ route('admin.matakuliah.index') }}">
          <i class="bi bi-book"></i>
          <span>Data Mata Kuliah</span>
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link {{ request()->is('admin/ruang*') ? '' : 'collapsed' }}" href="{{ route('admin.ruang.index') }}">
          <i class="bi bi-building"></i>
          <span>Data Ruang</span>
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link {{ request()->is('admin/golongan*') ? '' : 'collapsed' }}" href="{{ route('admin.golongan.index') }}">
          <i class="bi bi-layers"></i>
          <span>Data Golongan/Kelas</span>
        </a>
      </li>

      <li class="nav-heading">Akademik</li>

      <li class="nav-item">
        <a class="nav-link {{ request()->is('admin/jadwal*') ? '' : 'collapsed' }}" href="{{ route('admin.jadwal.index') }}">
          <i class="bi bi-calendar-event"></i>
          <span>Jadwal Akademik</span>
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link {{ request()->is('admin/pengampu*') ? '' : 'collapsed' }}" href="{{ route('admin.pengampu.index') }}">
          <i class="bi bi-person-check"></i>
          <span>Dosen Pengampu</span>
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link {{ request()->is('admin/krs*') ? '' : 'collapsed' }}" href="{{ route('admin.krs.index') }}">
          <i class="bi bi-journal-check"></i>
          <span>Data KRS Mahasiswa</span>
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link {{ request()->is('admin/presensi*') ? '' : 'collapsed' }}" href="{{ route('admin.presensi.index') }}">
          <i class="bi bi-card-checklist"></i>
          <span>Presensi Mahasiswa</span>
        </a>
      </li>

      <li class="nav-heading">Laporan</li>

      <li class="nav-item">
        <a class="nav-link {{ request()->is('admin/laporan/presensi*') ? '' : 'collapsed' }}" href="{{ route('admin.laporan.presensi') }}">
          <i class="bi bi-file-earmark-text"></i>
          <span>Laporan Presensi</span>
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link {{ request()->is('admin/laporan/jadwal*') ? '' : 'collapsed' }}" href="{{ route('admin.laporan.jadwal') }}">
          <i class="bi bi-file-earmark-pdf"></i>
          <span>Laporan Jadwal</span>
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link {{ request()->is('admin/laporan/krs*') ? '' : 'collapsed' }}" href="{{ route('admin.laporan.krs') }}">
          <i class="bi bi-file-earmark-spreadsheet"></i>
          <span>Laporan KRS</span>
        </a>
      </li>

    </ul>

  </aside><!-- End Sidebar-->

  <main id="main" class="main">

    <div class="pagetitle">
      <h1>@yield('page-title')</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
          @yield('breadcrumb')
        </ol>
      </nav>
    </div><!-- End Page Title -->

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @yield('content')

  </main><!-- End #main -->



  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Vendor JS Files -->
  <script src="{{ asset('assets/vendor/apexcharts/apexcharts.min.js') }}"></script>
  <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('assets/vendor/chart.js/chart.umd.js') }}"></script>
  <script src="{{ asset('assets/vendor/echarts/echarts.min.js') }}"></script>
  <script src="{{ asset('assets/vendor/quill/quill.min.js') }}"></script>
  <script src="{{ asset('assets/vendor/simple-datatables/simple-datatables.js') }}"></script>
  <script src="{{ asset('assets/vendor/tinymce/tinymce.min.js') }}"></script>
  <script src="{{ asset('assets/vendor/php-email-form/validate.js') }}"></script>

  <!-- Template Main JS File -->
  <script src="{{ asset('assets/js/main.js') }}"></script>

</body>

</html>
