@extends('layouts.admin')

@section('title', 'Data Ruang')
@section('page-title', 'Kelola Data Ruang')

@section('breadcrumb')
    <li class="breadcrumb-item active">Ruang</li>
@endsection

@section('content')
    <section class="section">
      <div class="row">
        <div class="col-lg-4">
          <div class="card">
            <div class="card-body">
              <h5 class="card-title">Tambah Ruang</h5>
              <form action="{{ route('admin.ruang.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                  <label for="nama_ruang" class="form-label">Nama Ruang</label>
                  <input type="text" class="form-control" name="nama_ruang" id="nama_ruang" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Tambah</button>
              </form>
            </div>
          </div>
        </div>
        <div class="col-lg-8">
          <div class="card">
            <div class="card-body">
              <h5 class="card-title">Daftar Ruang</h5>

              <table class="table datatable">
                <thead>
                  <tr>
                    <th>ID</th>
                    <th>Nama Ruang</th>
                    <th>Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($ruang as $r)
                  <tr>
                    <td>{{ $r->id_ruang }}</td>
                    <td>{{ $r->nama_ruang }}</td>
                    <td>
                      <form action="{{ route('admin.ruang.destroy', $r->id_ruang) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Hapus ruang ini?')"><i class="bi bi-trash"></i></button>
                      </form>
                    </td>
                  </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </section>
@endsection
