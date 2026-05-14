@extends('layouts.mahasiswa')

@section('title', 'Profil Mahasiswa')
@section('page-title', 'Profil Saya')

@section('breadcrumb')
    <li class="breadcrumb-item active">Profil</li>
@endsection

@section('content')
<section class="section profile">
  <div class="row">
    <div class="col-xl-4">
      <div class="card shadow-sm border-0">
        <div class="card-body profile-card pt-4 d-flex flex-column align-items-center">
          <div class="avatar-circle bg-primary text-white mb-3 shadow" style="width: 120px; height: 120px; font-size: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold;">
            {{ strtoupper(substr($mahasiswa->Nama ?? Auth::user()->name, 0, 1)) }}
          </div>
          <h2 class="fw-bold">{{ $mahasiswa->Nama ?? Auth::user()->name }}</h2>
          <h3 class="text-muted">{{ $mahasiswa->NIM ?? '-' }}</h3>
          <div class="social-links mt-2">
            <span class="badge bg-primary-light text-primary border border-primary-subtle px-3 py-2 rounded-pill">
                Mahasiswa Aktif
            </span>
          </div>
        </div>
      </div>
    </div>

    <div class="col-xl-8">
      <div class="card shadow-sm border-0">
        <div class="card-body pt-3">
          <!-- Bordered Tabs -->
          <ul class="nav nav-tabs nav-tabs-bordered">
            <li class="nav-item">
              <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#profile-overview">Detail Informasi</button>
            </li>
          </ul>
          <div class="tab-content pt-2">
            <div class="tab-pane fade show active profile-overview" id="profile-overview">
              <h5 class="card-title fw-bold">Detail Profil</h5>

              <div class="row mb-3">
                <div class="col-lg-3 col-md-4 label text-muted">Nama Lengkap</div>
                <div class="col-lg-9 col-md-8 fw-bold">{{ $mahasiswa->Nama ?? '-' }}</div>
              </div>

              <div class="row mb-3">
                <div class="col-lg-3 col-md-4 label text-muted">NIM</div>
                <div class="col-lg-9 col-md-8 fw-bold">{{ $mahasiswa->NIM ?? '-' }}</div>
              </div>

              <div class="row mb-3">
                <div class="col-lg-3 col-md-4 label text-muted">Golongan/Kelas</div>
                <div class="col-lg-9 col-md-8">
                    <span class="badge bg-info-light text-info border border-info-subtle px-3">{{ $mahasiswa->golongan->nama_Gol ?? '-' }}</span>
                </div>
              </div>

              <div class="row mb-3">
                <div class="col-lg-3 col-md-4 label text-muted">Semester</div>
                <div class="col-lg-9 col-md-8">
                    <span class="badge bg-secondary-light text-secondary border border-secondary-subtle px-3">{{ $mahasiswa->Semester ?? '-' }}</span>
                </div>
              </div>

              <div class="row mb-3">
                <div class="col-lg-3 col-md-4 label text-muted">No. HP</div>
                <div class="col-lg-9 col-md-8">{{ $mahasiswa->Nohp ?? '-' }}</div>
              </div>

              <div class="row mb-3">
                <div class="col-lg-3 col-md-4 label text-muted">Email</div>
                <div class="col-lg-9 col-md-8">{{ Auth::user()->email }}</div>
              </div>

              <div class="row mb-3">
                <div class="col-lg-3 col-md-4 label text-muted">Alamat</div>
                <div class="col-lg-9 col-md-8">{{ $mahasiswa->Alamat ?? '-' }}</div>
              </div>

            </div>
          </div><!-- End Bordered Tabs -->
        </div>
      </div>
    </div>
  </div>
</section>

<style>
  .bg-primary-light { background-color: rgba(65, 84, 241, 0.1); }
  .bg-info-light { background-color: rgba(1, 202, 240, 0.1); }
  .bg-secondary-light { background-color: rgba(108, 117, 125, 0.1); }
  .profile .profile-card h2 {
    font-size: 24px;
    font-weight: 700;
    color: #2c384e;
    margin: 10px 0 0 0;
  }
  .profile .profile-card h3 {
    font-size: 18px;
  }
  .profile .profile-overview .label {
    font-weight: 600;
    color: rgba(1, 41, 112, 0.6);
  }
</style>
@endsection
