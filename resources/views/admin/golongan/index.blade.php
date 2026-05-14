@extends('layouts.admin')

@section('title', 'Data Golongan/Kelas')
@section('page-title', 'Kelola Data Golongan/Kelas')

@section('breadcrumb')
    <li class="breadcrumb-item active">Golongan</li>
@endsection

@section('content')
    <section class="section">
      <div class="row">
        <div class="col-lg-4">
          <div class="card">
            <div class="card-body">
              <h5 class="card-title">Tambah Golongan</h5>
              <form action="{{ route('admin.golongan.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                  <label for="nama_Gol" class="form-label">Nama Golongan/Kelas</label>
                  <input type="text" class="form-control" name="nama_Gol" id="nama_Gol" required placeholder="Contoh: TI-A">
                </div>
                <button type="submit" class="btn btn-primary w-100">Tambah</button>
              </form>
            </div>
          </div>
        </div>
        <div class="col-lg-8">
          <div class="card">
            <div class="card-body">
              <h5 class="card-title">Daftar Golongan/Kelas</h5>

              <table class="table datatable">
                <thead>
                  <tr>
                    <th>ID</th>
                    <th>Nama Golongan</th>
                    <th>Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($golongan as $g)
                  <tr>
                    <td>{{ $g->id_Gol }}</td>
                    <td>{{ $g->nama_Gol }}</td>
                    <td>
                      <form action="{{ route('admin.golongan.destroy', $g->id_Gol) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Hapus golongan ini?')"><i class="bi bi-trash"></i></button>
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
