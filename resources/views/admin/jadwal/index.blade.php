@extends('layouts.admin')

@section('title', 'Jadwal Akademik')
@section('page-title', 'Kelola Jadwal Akademik')

@section('breadcrumb')
    <li class="breadcrumb-item active">Jadwal</li>
@endsection

@section('content')
    <section class="section">
      <div class="row">
        <div class="col-lg-12">
          <div class="card shadow-sm">
            <div class="card-body">
              <h5 class="card-title mb-0">Jadwal Perkuliahan</h5>
              <a href="{{ route('admin.jadwal.create') }}" class="btn btn-primary mb-3">
                <i class="bi bi-plus-lg me-1"></i> Tambah Jadwal
              </a>

              <div class="table-responsive">
                <table class="table table-hover datatable align-middle">
                  <thead class="table-light">
                    <tr>
                      <th class="text-center">Hari</th>
                      <th>Mata Kuliah</th>
                      <th>Ruang</th>
                      <th class="text-center">Golongan</th>
                      <th class="text-center">Aksi</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach($jadwal as $j)
                    <tr>
                      <td class="text-center">
                        <span class="badge bg-primary-light text-primary border border-primary-subtle px-3">
                          {{ $j->hari }}
                        </span>
                      </td>
                      <td>
                        <div class="fw-semibold text-dark">{{ $j->matakuliah->Nama_mk ?? '-' }}</div>
                        <small class="text-muted">{{ $j->matakuliah->Kode_mk ?? '' }}</small>
                      </td>
                      <td>
                        <div class="d-flex align-items-center">
                          <i class="bi bi-building me-2 text-info"></i>
                          <span>{{ $j->ruang->nama_ruang ?? '-' }}</span>
                        </div>
                      </td>
                      <td class="text-center">
                        <span class="badge bg-secondary-light text-secondary border border-secondary-subtle">
                          {{ $j->golongan->nama_Gol ?? '-' }}
                        </span>
                      </td>
                      <td class="text-center">
                        <div class="btn-group" role="group">
                          <a href="{{ route('admin.jadwal.edit', $j->id) }}" class="btn btn-outline-warning btn-sm" title="Edit Data">
                            <i class="bi bi-pencil"></i>
                          </a>
                          <form action="{{ route('admin.jadwal.destroy', $j->id) }}" method="POST" class="d-inline ms-1">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm" title="Hapus Data" onclick="return confirm('Yakin ingin menghapus jadwal ini?')">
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
      .bg-primary-light { background-color: rgba(13, 110, 253, 0.1); }
      .bg-secondary-light { background-color: rgba(108, 117, 125, 0.1); }
      .table > :not(caption) > * > * {
        padding: 0.75rem 0.75rem;
      }
    </style>
@endsection
