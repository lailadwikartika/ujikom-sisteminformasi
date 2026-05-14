@extends('layouts.admin')

@section('title', 'Presensi Mahasiswa')
@section('page-title', 'Data Presensi Mahasiswa')

@section('breadcrumb')
    <li class="breadcrumb-item active">Presensi</li>
@endsection

@section('content')
    <section class="section">
      <div class="row">
        <div class="col-lg-12">
          <div class="card shadow-sm">
            <div class="card-body">
              <h5 class="card-title mb-0">Daftar Kehadiran Mahasiswa</h5>
              <a href="{{ route('admin.presensi.create') }}" class="btn btn-primary mb-3">
                <i class="bi bi-plus-lg me-1"></i> Catat Kehadiran
              </a>

              <div class="table-responsive">
                <table class="table table-hover datatable align-middle">
                  <thead class="table-light">
                    <tr>
                      <th class="text-center">Tanggal</th>
                      <th>Mahasiswa</th>
                      <th>Mata Kuliah</th>
                      <th class="text-center">Status</th>
                      <th class="text-center">Aksi</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach($presensi as $p)
                    <tr>
                      <td class="text-center">
                        <div class="fw-semibold text-dark">{{ \Carbon\Carbon::parse($p->tanggal)->format('d/m/Y') }}</div>
                        <small class="text-muted">{{ $p->hari }}</small>
                      </td>
                      <td>
                        <div class="d-flex align-items-center">
                          <div class="avatar-circle me-2 bg-primary-light text-primary">
                            {{ strtoupper(substr($p->mahasiswa->Nama ?? 'M', 0, 1)) }}
                          </div>
                          <div>
                            <div class="fw-semibold text-dark">{{ $p->mahasiswa->Nama ?? '-' }}</div>
                            <small class="text-muted">NIM: {{ $p->NIM }}</small>
                          </div>
                        </div>
                      </td>
                      <td>
                        <div class="d-flex align-items-center">
                          <i class="bi bi-book me-2 text-info"></i>
                          <span>{{ $p->matakuliah->Nama_mk ?? '-' }}</span>
                        </div>
                      </td>
                      <td class="text-center">
                        @php
                          $badgeClass = 'bg-secondary';
                          if($p->status_kehadiran == 'Hadir') $badgeClass = 'bg-success';
                          elseif($p->status_kehadiran == 'Izin') $badgeClass = 'bg-warning';
                          elseif($p->status_kehadiran == 'Sakit') $badgeClass = 'bg-info';
                          elseif($p->status_kehadiran == 'Alpha') $badgeClass = 'bg-danger';
                        @endphp
                        <span class="badge {{ $badgeClass }}-light text-{{ str_replace('bg-', '', $badgeClass) }} border border-{{ str_replace('bg-', '', $badgeClass) }}-subtle px-3">
                          {{ $p->status_kehadiran }}
                        </span>
                      </td>
                      <td class="text-center">
                        <div class="btn-group" role="group">
                          <a href="{{ route('admin.presensi.edit', $p->id) }}" class="btn btn-outline-warning btn-sm" title="Edit Data">
                            <i class="bi bi-pencil"></i>
                          </a>
                          <form action="{{ route('admin.presensi.destroy', $p->id) }}" method="POST" class="d-inline ms-1">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm" title="Hapus Data" onclick="return confirm('Yakin ingin menghapus data presensi ini?')">
                              <i class="bi bi-trash"></i>
                            </button>
                          </form>
                        </div>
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
      .avatar-circle {
        width: 35px;
        height: 35px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: 14px;
      }
      .bg-primary-light { background-color: rgba(13, 110, 253, 0.1); }
      .bg-success-light { background-color: rgba(25, 135, 84, 0.1); }
      .bg-warning-light { background-color: rgba(255, 193, 7, 0.1); }
      .bg-info-light { background-color: rgba(13, 202, 240, 0.1); }
      .bg-danger-light { background-color: rgba(220, 53, 69, 0.1); }
      .bg-secondary-light { background-color: rgba(108, 117, 125, 0.1); }
      .table > :not(caption) > * > * {
        padding: 0.75rem 0.75rem;
      }
    </style>
@endsection
