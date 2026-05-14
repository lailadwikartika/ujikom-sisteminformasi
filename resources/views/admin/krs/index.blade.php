@extends('layouts.admin')

@section('title', 'Data KRS')
@section('page-title', 'Data KRS Mahasiswa')

@section('breadcrumb')
    <li class="breadcrumb-item active">KRS</li>
@endsection

@section('content')
    <section class="section">
      <div class="row">
        <div class="col-lg-12">
          <div class="card shadow-sm">
            <div class="card-body">
              <h5 class="card-title mb-0">Daftar KRS Mahasiswa</h5>
              <a href="{{ route('admin.krs.create') }}" class="btn btn-primary mb-3">
                <i class="bi bi-plus-lg me-1"></i> Tambah KRS
              </a>

              <div class="table-responsive">
                <table class="table table-hover datatable align-middle">
                  <thead class="table-light">
                    <tr>
                      <th>Mahasiswa</th>
                      <th>Mata Kuliah</th>
                      <th class="text-center">SKS</th>
                      <th class="text-center">Aksi</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach($krs as $k)
                    <tr>
                      <td>
                        <div class="d-flex align-items-center">
                          <div class="avatar-circle me-2 bg-primary-light text-primary">
                            {{ strtoupper(substr($k->mahasiswa->Nama ?? 'M', 0, 1)) }}
                          </div>
                          <div>
                            <div class="fw-semibold text-dark">{{ $k->mahasiswa->Nama ?? '-' }}</div>
                            <small class="text-muted">NIM: {{ $k->NIM }}</small>
                          </div>
                        </div>
                      </td>
                      <td>
                        <div class="d-flex align-items-center">
                          <div class="avatar-circle me-2 bg-info-light text-info">
                            <i class="bi bi-book"></i>
                          </div>
                          <div>
                            <div class="fw-semibold text-dark">{{ $k->matakuliah->Nama_mk ?? '-' }}</div>
                            <small class="text-muted">Kode: {{ $k->Kode_mk }}</small>
                          </div>
                        </div>
                      </td>
                      <td class="text-center">
                        <span class="badge bg-secondary-light text-secondary border border-secondary-subtle">
                          {{ $k->matakuliah->sks ?? 0 }} SKS
                        </span>
                      </td>
                      <td class="text-center">
                        <div class="btn-group" role="group">
                          <a href="{{ route('admin.krs.edit', $k->id) }}" class="btn btn-outline-warning btn-sm" title="Edit Data">
                            <i class="bi bi-pencil"></i>
                          </a>
                          <form action="{{ route('admin.krs.destroy', $k->id) }}" method="POST" class="d-inline ms-1">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm" title="Hapus Data" onclick="return confirm('Yakin ingin menghapus data KRS ini?')">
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
      .bg-info-light { background-color: rgba(13, 202, 240, 0.1); }
      .bg-secondary-light { background-color: rgba(108, 117, 125, 0.1); }
      .table > :not(caption) > * > * {
        padding: 0.75rem 0.75rem;
      }
    </style>
@endsection
