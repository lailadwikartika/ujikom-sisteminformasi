@extends('layouts.mahasiswa')

@section('title', 'Jadwal Kuliah')
@section('page-title', 'Jadwal Perkuliahan Saya')

@section('breadcrumb')
    <li class="breadcrumb-item active">Jadwal</li>
@endsection

@section('content')
<section class="section">
  <div class="row">
    <div class="col-lg-12">
      <div class="card shadow-sm border-0">
        <div class="card-body">
          <h5 class="card-title mt-3 mb-4">Jadwal Mingguan</h5>

          <div class="table-responsive">
            <table class="table table-hover align-middle">
              <thead class="table-light">
                <tr>
                  <th class="text-center" style="width: 120px;">Hari</th>
                  <th>Mata Kuliah</th>
                  <th>Ruang</th>
                  <th class="text-center">Golongan/Kelas</th>
                </tr>
              </thead>
              <tbody>
                @forelse($jadwal as $j)
                <tr>
                  <td class="text-center">
                    <span class="badge bg-primary-light text-primary border border-primary-subtle px-3 py-2 rounded-3 w-100">
                      {{ $j->hari }}
                    </span>
                  </td>
                  <td>
                    <div class="fw-bold text-dark">{{ $j->matakuliah->Nama_mk ?? '-' }}</div>
                    <small class="text-muted">Kode: {{ $j->Kode_mk }}</small>
                  </td>
                  <td>
                    <div class="d-flex align-items-center">
                      <div class="bg-info-light text-info rounded p-2 me-2">
                        <i class="bi bi-building"></i>
                      </div>
                      <span class="fw-semibold">{{ $j->ruang->nama_ruang ?? '-' }}</span>
                    </div>
                  </td>
                  <td class="text-center">
                    <span class="badge bg-secondary-light text-secondary">{{ $j->golongan->nama_Gol ?? '-' }}</span>
                  </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center py-5">
                        <div class="mb-3">
                            <i class="bi bi-calendar-x text-muted" style="font-size: 3rem;"></i>
                        </div>
                        <p class="text-muted">Jadwal belum tersedia. Pastikan Anda sudah mengisi KRS dan memilih kelas yang sesuai.</p>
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
  .bg-info-light { background-color: rgba(1, 202, 240, 0.1); }
  .bg-secondary-light { background-color: rgba(108, 117, 125, 0.1); }
  .table > :not(caption) > * > * {
    padding: 1rem 0.75rem;
  }
</style>
@endsection
