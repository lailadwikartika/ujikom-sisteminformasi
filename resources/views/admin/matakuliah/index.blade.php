@extends('layouts.admin')

@section('title', 'Data Mata Kuliah')
@section('page-title', 'Kelola Data Mata Kuliah')

@section('breadcrumb')
    <li class="breadcrumb-item active">Mata Kuliah</li>
@endsection

@section('content')
    <section class="section">
      <div class="row">
        <div class="col-lg-12">
          <div class="card shadow-sm">
            <div class="card-body">
              <h5 class="card-title mb-0">Daftar Mata Kuliah</h5>
              <a href="{{ route('admin.matakuliah.create') }}" class="btn btn-primary mb-3">
                <i class="bi bi-plus-lg me-1"></i> Tambah Mata Kuliah
              </a>

              <div class="table-responsive">
                <table class="table table-hover datatable align-middle">
                  <thead class="table-light">
                    <tr>
                      <th class="text-center" style="width: 150px;">Kode MK</th>
                      <th>Nama Mata Kuliah</th>
                      <th class="text-center">SKS</th>
                      <th class="text-center">Semester</th>
                      <th class="text-center">Aksi</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach($matakuliah as $mk)
                    <tr>
                      <td class="text-center fw-bold">{{ $mk->Kode_mk }}</td>
                      <td>
                        <div class="d-flex align-items-center">
                          <div class="avatar-circle me-2 bg-warning-light text-warning">
                            <i class="bi bi-book"></i>
                          </div>
                          <span class="fw-semibold text-dark">{{ $mk->Nama_mk }}</span>
                        </div>
                      </td>
                      <td class="text-center">
                        <span class="badge bg-primary-light text-primary border border-primary-subtle rounded-pill">
                          {{ $mk->sks }} SKS
                        </span>
                      </td>
                      <td class="text-center">
                        <span class="badge bg-info-light text-info border border-info-subtle">
                          Semester {{ $mk->semester }}
                        </span>
                      </td>
                      <td class="text-center">
                        <div class="btn-group" role="group">
                          <a href="{{ route('admin.matakuliah.edit', $mk->Kode_mk) }}" class="btn btn-outline-warning btn-sm" title="Edit Data">
                            <i class="bi bi-pencil"></i>
                          </a>
                          <form action="{{ route('admin.matakuliah.destroy', $mk->Kode_mk) }}" method="POST" class="d-inline ms-1">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm" title="Hapus Data" onclick="return confirm('Yakin ingin menghapus mata kuliah {{ $mk->Nama_mk }}?')">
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
      .bg-warning-light { background-color: rgba(255, 193, 7, 0.1); }
      .bg-primary-light { background-color: rgba(13, 110, 253, 0.1); }
      .bg-info-light { background-color: rgba(13, 202, 240, 0.1); }
      .table > :not(caption) > * > * {
        padding: 0.75rem 0.75rem;
      }
    </style>
@endsection
