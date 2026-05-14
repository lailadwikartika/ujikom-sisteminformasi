<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>@yield('title') - SI Akademik Mahasiswa</title>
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
      <a href="{{ route('mahasiswa.dashboard') }}" class="logo d-flex align-items-center">
        <span class="d-none d-lg-block text-primary">Portal Mahasiswa</span>
      </a>
      <i class="bi bi-list toggle-sidebar-btn"></i>
    </div><!-- End Logo -->

    <nav class="header-nav ms-auto">
      <ul class="d-flex align-items-center">

        <li class="nav-item dropdown pe-3">

          <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
            <div class="avatar-circle bg-primary text-white me-2" style="width: 35px; height: 35px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold;">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>
            <span class="d-none d-md-block dropdown-toggle ps-2">{{ Auth::user()->name }}</span>
          </a><!-- End Profile Iamge Icon -->

          <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
            <li class="dropdown-header">
              <h6>{{ Auth::user()->name }}</h6>
              <span>{{ ucfirst(Auth::user()->role) }}</span>
            </li>
            <li><hr class="dropdown-divider"></li>
            <li>
              <a class="dropdown-item d-flex align-items-center" href="{{ route('mahasiswa.profile') }}">
                <i class="bi bi-person"></i>
                <span>Profil Saya</span>
              </a>
            </li>
            <li><hr class="dropdown-divider"></li>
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
        <a class="nav-link {{ request()->is('mahasiswa/dashboard') ? '' : 'collapsed' }}" href="{{ route('mahasiswa.dashboard') }}">
          <i class="bi bi-grid"></i>
          <span>Dashboard</span>
        </a>
      </li>

      <li class="nav-heading">Akademik Saya</li>

      <li class="nav-item">
        <a class="nav-link {{ request()->is('mahasiswa/profile') ? '' : 'collapsed' }}" href="{{ route('mahasiswa.profile') }}">
          <i class="bi bi-person"></i>
          <span>Profil Mahasiswa</span>
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link {{ request()->is('mahasiswa/krs') ? '' : 'collapsed' }}" href="{{ route('mahasiswa.krs.index') }}">
          <i class="bi bi-journal-plus"></i>
          <span>Isi KRS</span>
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link {{ request()->is('mahasiswa/my-krs') ? '' : 'collapsed' }}" href="{{ route('mahasiswa.krs.my') }}">
          <i class="bi bi-journal-check"></i>
          <span>KRS Diambil</span>
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link {{ request()->is('mahasiswa/jadwal') ? '' : 'collapsed' }}" href="{{ route('mahasiswa.jadwal') }}">
          <i class="bi bi-calendar3"></i>
          <span>Jadwal Kuliah</span>
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link {{ request()->is('mahasiswa/ruang') ? '' : 'collapsed' }}" href="{{ route('mahasiswa.ruang') }}">
          <i class="bi bi-building"></i>
          <span>Ruang Kuliah</span>
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link {{ request()->is('mahasiswa/dosen') ? '' : 'collapsed' }}" href="{{ route('mahasiswa.dosen') }}">
          <i class="bi bi-person-video3"></i>
          <span>Dosen Pengampu</span>
        </a>
      </li>

      <li class="nav-heading">Kehadiran</li>

      <li class="nav-item">
        <a class="nav-link {{ request()->is('mahasiswa/presensi') && !request()->is('mahasiswa/presensi/history') ? '' : 'collapsed' }}" href="{{ route('mahasiswa.presensi.index') }}">
          <i class="bi bi-qr-code-scan"></i>
          <span>Lakukan Presensi</span>
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link {{ request()->is('mahasiswa/presensi/history') ? '' : 'collapsed' }}" href="{{ route('mahasiswa.presensi.history') }}">
          <i class="bi bi-clock-history"></i>
          <span>Riwayat Presensi</span>
        </a>
      </li>

    </ul>

  </aside><!-- End Sidebar-->

  <main id="main" class="main">

    <div class="pagetitle">
      <h1>@yield('page-title')</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('mahasiswa.dashboard') }}">Home</a></li>
          @yield('breadcrumb')
        </ol>
      </nav>
    </div><!-- End Page Title -->

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-1"></i>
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
