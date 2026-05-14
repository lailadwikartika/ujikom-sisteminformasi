@extends('layouts.admin')

@section('title', 'Data Mahasiswa')
@section('page-title', 'Kelola Data Mahasiswa')

@section('breadcrumb')
    <li class="breadcrumb-item active">Mahasiswa</li>
@endsection

@section('content')
    <section class="section">
      <div class="row">
        <div class="col-lg-12">
          <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title mb-0">Daftar Mahasiswa</h5>
                <a href="{{ route('admin.mahasiswa.create') }}" class="btn btn-primary mb-3">
                  <i class="bi bi-plus-lg me-1"></i> Tambah Mahasiswa
                </a>
              

              <div class="table-responsive">
                <table class="table table-hover datatable align-middle">
                  <thead class="table-light">
                    <tr>
                      <th class="text-center" style="width: 150px;">NIM</th>
                      <th>Nama</th>
                      <th class="text-center">Golongan</th>
                      <th class="text-center">Semester</th>
                      <th>No. HP</th>
                      <th class="text-center">Aksi</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach($mahasiswa as $mhs)
                    <tr>
                      <td class="text-center fw-bold">{{ $mhs->NIM }}</td>
                      <td>
                        <div class="d-flex align-items-center">
                          <div class="avatar-circle me-2 bg-primary-light text-primary">
                            {{ strtoupper(substr($mhs->Nama, 0, 1)) }}
                          </div>
                          <span>{{ $mhs->Nama }}</span>
                        </div>
                      </td>
                      <td class="text-center">
                        <span class="badge bg-info-light text-info border border-info-subtle">
                          {{ $mhs->golongan->nama_Gol ?? '-' }}
                        </span>
                      </td>
                      <td class="text-center">
                        <span class="badge bg-secondary-light text-secondary border border-secondary-subtle">
                          Smtr {{ $mhs->Semester }}
                        </span>
                      </td>
                      <td><i class="bi bi-telephone me-1 text-muted"></i>{{ $mhs->Nohp }}</td>
                      <td class="text-center">
                        <div class="btn-group" role="group">
                          <a href="{{ route('admin.mahasiswa.edit', $mhs->NIM) }}" class="btn btn-outline-warning btn-sm" title="Edit Data">
                            <i class="bi bi-pencil"></i>
                          </a>
                          <form action="{{ route('admin.mahasiswa.destroy', $mhs->NIM) }}" method="POST" class="d-inline ms-1">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm" title="Hapus Data" onclick="return confirm('Yakin ingin menghapus data mahasiswa {{ $mhs->Nama }}?')">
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
