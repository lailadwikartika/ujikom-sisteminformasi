@extends('layouts.admin')

@section('title', 'Dosen Pengampu')
@section('page-title', 'Dosen Pengampu Mata Kuliah')

@section('breadcrumb')
    <li class="breadcrumb-item active">Pengampu</li>
@endsection

@section('content')
    <section class="section">
      <div class="row">
        <div class="col-lg-12">
          <div class="card shadow-sm">
            <div class="card-body">
              <h5 class="card-title mb-0">Daftar Pengampu</h5>
              <a href="{{ route('admin.pengampu.create') }}" class="btn btn-primary mb-3">
                <i class="bi bi-plus-lg me-1"></i> Set Pengampu
              </a>

              <div class="table-responsive">
                <table class="table table-hover datatable align-middle">
                  <thead class="table-light">
                    <tr>
                      <th>Mata Kuliah</th>
                      <th>Dosen Pengampu</th>
                      <th class="text-center">Aksi</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach($pengampu as $p)
                    <tr>
                      <td>
                        <div class="d-flex align-items-center">
                          <div class="avatar-circle me-2 bg-info-light text-info">
                            <i class="bi bi-book"></i>
                          </div>
                          <div>
                            <div class="fw-semibold text-dark">{{ $p->matakuliah->Nama_mk ?? '-' }}</div>
                            <small class="text-muted">{{ $p->Kode_mk }}</small>
                          </div>
                        </div>
                      </td>
                      <td>
                        <div class="d-flex align-items-center">
                          <div class="avatar-circle me-2 bg-success-light text-success">
                            {{ strtoupper(substr($p->dosen->Nama ?? 'D', 0, 1)) }}
                          </div>
                          <div>
                            <div class="fw-semibold text-dark">{{ $p->dosen->Nama ?? '-' }}</div>
                            <small class="text-muted">NIP: {{ $p->NIP }}</small>
                          </div>
                        </div>
                      </td>
                      <td class="text-center">
                        <div class="btn-group" role="group">
                          <a href="{{ route('admin.pengampu.edit', $p->id) }}" class="btn btn-outline-warning btn-sm" title="Edit Data">
                            <i class="bi bi-pencil"></i>
                          </a>
                          <form action="{{ route('admin.pengampu.destroy', $p->id) }}" method="POST" class="d-inline ms-1">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm" title="Hapus Data" onclick="return confirm('Yakin ingin menghapus pengampu mata kuliah ini?')">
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
      .bg-info-light { background-color: rgba(13, 202, 240, 0.1); }
      .bg-success-light { background-color: rgba(25, 135, 84, 0.1); }
      .table > :not(caption) > * > * {
        padding: 0.75rem 0.75rem;
      }
    </style>
@endsection
