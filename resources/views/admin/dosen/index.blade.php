@extends('layouts.admin')

@section('title', 'Data Dosen')
@section('page-title', 'Kelola Data Dosen')

@section('breadcrumb')
    <li class="breadcrumb-item active">Dosen</li>
@endsection

@section('content')
    <section class="section">
      <div class="row">
        <div class="col-lg-12">
          <div class="card shadow-sm">
            <div class="card-body">
              <h5 class="card-title mb-0">Daftar Dosen</h5>
              <a href="{{ route('admin.dosen.create') }}" class="btn btn-primary mb-3">
                <i class="bi bi-plus-lg me-1"></i> Tambah Dosen
              </a>

              <div class="table-responsive">
                <table class="table table-hover datatable align-middle">
                  <thead class="table-light">
                    <tr>
                      <th class="text-center" style="width: 200px;">NIP</th>
                      <th>Nama</th>
                      <th>No. HP</th>
                      <th>Alamat</th>
                      <th class="text-center">Aksi</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach($dosen as $dsn)
                    <tr>
                      <td class="text-center fw-bold">{{ $dsn->NIP }}</td>
                      <td>
                        <div class="d-flex align-items-center">
                          <div class="avatar-circle me-2 bg-success-light text-success">
                            {{ strtoupper(substr($dsn->Nama, 0, 1)) }}
                          </div>
                          <span>{{ $dsn->Nama }}</span>
                        </div>
                      </td>
                      <td><i class="bi bi-telephone me-1 text-muted"></i>{{ $dsn->Nohp }}</td>
                      <td><i class="bi bi-geo-alt me-1 text-muted"></i>{{ Str::limit($dsn->Alamat, 40) }}</td>
                      <td class="text-center">
                        <div class="btn-group" role="group">
                          <a href="{{ route('admin.dosen.edit', $dsn->NIP) }}" class="btn btn-outline-warning btn-sm" title="Edit Data">
                            <i class="bi bi-pencil"></i>
                          </a>
                          <form action="{{ route('admin.dosen.destroy', $dsn->NIP) }}" method="POST" class="d-inline ms-1">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm" title="Hapus Data" onclick="return confirm('Yakin ingin menghapus data dosen {{ $dsn->Nama }}?')">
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
      .bg-success-light { background-color: rgba(25, 135, 84, 0.1); }
      .table > :not(caption) > * > * {
        padding: 0.75rem 0.75rem;
      }
    </style>
@endsection
