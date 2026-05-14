@extends('layouts.mahasiswa')

@section('title', 'Riwayat Presensi')
@section('page-title', 'Riwayat Kehadiran Saya')

@section('breadcrumb')
    <li class="breadcrumb-item active">Riwayat Presensi</li>
@endsection

@section('content')
<section class="section">
  <div class="row">
    <div class="col-lg-12">
      <div class="card shadow-sm border-0">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center mb-4 mt-3">
            <h5 class="card-title p-0 m-0">Catatan Kehadiran</h5>
            <a href="{{ route('mahasiswa.presensi.index') }}" class="btn btn-primary rounded-pill btn-sm shadow-sm">
                <i class="bi bi-qr-code-scan me-1"></i> Lakukan Presensi
            </a>
          </div>

          <div class="table-responsive">
            <table class="table table-hover align-middle datatable">
              <thead class="table-light">
                <tr>
                  <th class="text-center" style="width: 150px;">Tanggal</th>
                  <th>Mata Kuliah</th>
                  <th class="text-center">Hari</th>
                  <th class="text-center">Status</th>
                </tr>
              </thead>
              <tbody>
                @forelse($history as $h)
                <tr>
                  <td class="text-center">
                    <div class="fw-bold text-dark">{{ \Carbon\Carbon::parse($h->tanggal)->format('d M Y') }}</div>
                  </td>
                  <td>
                    <div class="d-flex align-items-center">
                      <div class="bg-primary-light text-primary rounded p-2 me-2" style="width: 35px; height: 35px; display: flex; align-items: center; justify-content: center;">
                        <i class="bi bi-journal-text"></i>
                      </div>
                      <span class="fw-semibold">{{ $h->matakuliah->Nama_mk ?? '-' }}</span>
                    </div>
                  </td>
                  <td class="text-center text-muted">
                    {{ $h->hari }}
                  </td>
                  <td class="text-center">
                    <span class="badge bg-success-light text-success border border-success-subtle px-3 py-2 rounded-pill">
                      <i class="bi bi-check-circle me-1"></i> {{ $h->status_kehadiran }}
                    </span>
                  </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center py-5">
                        <div class="mb-3 text-muted">
                            <i class="bi bi-clock-history" style="font-size: 3rem;"></i>
                        </div>
                        <p class="text-muted">Belum ada riwayat kehadiran.</p>
                    </td>
                </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<style>
  .bg-primary-light { background-color: rgba(65, 84, 241, 0.1); }
  .bg-success-light { background-color: rgba(46, 202, 106, 0.1); }
  .table > :not(caption) > * > * {
    padding: 1rem 0.75rem;
  }
</style>
@endsection
