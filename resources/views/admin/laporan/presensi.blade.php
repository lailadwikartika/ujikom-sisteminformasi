@extends('layouts.admin')

@section('title', 'Laporan Presensi')
@section('page-title', 'Laporan Kehadiran Mahasiswa')

@section('breadcrumb')
    <li class="breadcrumb-item">Laporan</li>
    <li class="breadcrumb-item active">Presensi</li>
@endsection

@section('content')
    <section class="section">
      <div class="row">
        <div class="col-lg-12">
          <div class="card shadow-sm">
            <div class="card-body">
              <div class="d-flex justify-content-between align-items-center mb-4 mt-3">
                <h5 class="card-title p-0 m-0">Rekapitulasi Presensi</h5>
                <button onclick="window.print()" class="btn btn-outline-primary shadow-sm no-print">
                  <i class="bi bi-printer me-1"></i> Cetak Laporan
                </button>
              </div>

              <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle" id="reportTable">
                  <thead class="table-light">
                    <tr>
                      <th class="text-center" style="width: 50px;">No</th>
                      <th class="text-center">Tanggal</th>
                      <th>Mahasiswa</th>
                      <th>Mata Kuliah</th>
                      <th class="text-center">Status</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach($presensi as $p)
                    <tr>
                      <td class="text-center text-muted small">{{ $loop->iteration }}</td>
                      <td class="text-center">
                        <div class="fw-semibold">{{ \Carbon\Carbon::parse($p->tanggal)->format('d/m/Y') }}</div>
                        <small class="text-muted">{{ $p->hari }}</small>
                      </td>
                      <td>
                        <div class="fw-bold text-dark">{{ $p->mahasiswa->Nama ?? '-' }}</div>
                        <small class="text-muted">NIM: {{ $p->NIM }}</small>
                      </td>
                      <td>
                        <div class="fw-semibold text-dark">{{ $p->matakuliah->Nama_mk ?? '-' }}</div>
                        <small class="text-muted">{{ $p->Kode_mk }}</small>
                      </td>
                      <td class="text-center">
                        <span class="badge 
                          @if($p->status_kehadiran == 'Hadir') bg-success 
                          @elseif($p->status_kehadiran == 'Izin') bg-warning 
                          @elseif($p->status_kehadiran == 'Sakit') bg-info 
                          @else bg-danger @endif">
                          {{ $p->status_kehadiran }}
                        </span>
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
