@extends('layouts.admin')

@section('title', 'Laporan KRS')
@section('page-title', 'Laporan KRS Mahasiswa')

@section('breadcrumb')
    <li class="breadcrumb-item">Laporan</li>
    <li class="breadcrumb-item active">KRS</li>
@endsection

@section('content')
    <section class="section">
      <div class="row">
        <div class="col-lg-12">
          <div class="card shadow-sm">
            <div class="card-body">
              <div class="d-flex justify-content-between align-items-center mb-4 mt-3">
                <h5 class="card-title p-0 m-0">Rekapitulasi Pengambilan Mata Kuliah (KRS)</h5>
                <button onclick="window.print()" class="btn btn-outline-primary shadow-sm no-print">
                  <i class="bi bi-printer me-1"></i> Cetak Laporan
                </button>
              </div>

              <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                  <thead class="table-light">
                    <tr>
                      <th class="text-center" style="width: 50px;">No</th>
                      <th>Mahasiswa</th>
                      <th>Mata Kuliah</th>
                      <th class="text-center">SKS</th>
                      <th class="text-center">Semester</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach($krs as $k)
                    <tr>
                      <td class="text-center text-muted small">{{ $loop->iteration }}</td>
                      <td>
                        <div class="fw-bold text-dark">{{ $k->mahasiswa->Nama ?? '-' }}</div>
                        <small class="text-muted">NIM: {{ $k->NIM }}</small>
                      </td>
                      <td>
                        <div class="fw-semibold text-dark">{{ $k->matakuliah->Nama_mk ?? '-' }}</div>
                        <small class="text-muted">Kode: {{ $k->Kode_mk }}</small>
                      </td>
                      <td class="text-center">
                        <span class="badge bg-secondary-light text-secondary border border-secondary-subtle">
                          {{ $k->matakuliah->sks ?? 0 }} SKS
                        </span>
                      </td>
                      <td class="text-center">
                        <span class="text-muted">Semester {{ $k->matakuliah->semester ?? '-' }}</span>
                      </td>
                    </tr>
                    @endforeach
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <style>
      .bg-secondary-light { background-color: rgba(108, 117, 125, 0.1); }
      @media print {
        .no-print, .sidebar, .header, .footer, .back-to-top, .pagetitle nav {
          display: none !important;
        }
        main {
          margin-top: 0 !important;
          padding: 0 !important;
        }
        .card {
          border: none !important;
          box-shadow: none !important;
        }
        .section {
          padding: 0 !important;
        }
        table {
          width: 100% !important;
        }
      }
    </style>
@endsection
