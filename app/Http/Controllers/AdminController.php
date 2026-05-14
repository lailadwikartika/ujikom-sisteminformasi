<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $countMahasiswa = \App\Models\Mahasiswa::count();
        $countDosen = \App\Models\Dosen::count();
        $countMatakuliah = \App\Models\Matakuliah::count();
        $countJadwal = \App\Models\JadwalAkademik::count();
        $countGolongan = \App\Models\Golongan::count();
        $countRuang = \App\Models\Ruang::count();
        
        return view('admin.beranda-admin', compact(
            'countMahasiswa', 
            'countDosen', 
            'countMatakuliah', 
            'countJadwal',
            'countGolongan',
            'countRuang'
        ));
    }

    // Mahasiswa
    public function mahasiswaIndex()
    {
        $mahasiswa = \App\Models\Mahasiswa::with('golongan')->get();
        return view('admin.mahasiswa.index', compact('mahasiswa'));
    }

    public function mahasiswaCreate()
    {
        $golongan = \App\Models\Golongan::all();
        return view('admin.mahasiswa.create', compact('golongan'));
    }

    public function mahasiswaStore(Request $request)
    {
        $request->validate([
            'NIM' => 'required|unique:mahasiswa,NIM',
            'Nama' => 'required',
            'email' => 'required|email|unique:users,email',
            'id_Gol' => 'required',
            'Semester' => 'required|numeric',
        ]);

        $user = \App\Models\User::create([
            'name' => $request->Nama,
            'email' => $request->email,
            'password' => bcrypt($request->NIM), // Default password is NIM
            'role' => 'mahasiswa',
        ]);

        \App\Models\Mahasiswa::create([
            'NIM' => $request->NIM,
            'Nama' => $request->Nama,
            'Alamat' => $request->Alamat,
            'Nohp' => $request->Nohp,
            'Semester' => $request->Semester,
            'id_Gol' => $request->id_Gol,
            'user_id' => $user->id,
        ]);

        return redirect()->route('admin.mahasiswa.index')->with('success', 'Data Mahasiswa berhasil ditambahkan.');
    }

    public function mahasiswaEdit($nim)
    {
        $mahasiswa = \App\Models\Mahasiswa::findOrFail($nim);
        $golongan = \App\Models\Golongan::all();
        return view('admin.mahasiswa.edit', compact('mahasiswa', 'golongan'));
    }

    public function mahasiswaUpdate(Request $request, $nim)
    {
        $mahasiswa = \App\Models\Mahasiswa::findOrFail($nim);
        $mahasiswa->update($request->all());
        
        $user = \App\Models\User::find($mahasiswa->user_id);
        $user->update(['name' => $request->Nama]);

        return redirect()->route('admin.mahasiswa.index')->with('success', 'Data Mahasiswa berhasil diperbarui.');
    }

    public function mahasiswaDestroy($nim)
    {
        $mahasiswa = \App\Models\Mahasiswa::findOrFail($nim);
        \App\Models\User::destroy($mahasiswa->user_id);
        $mahasiswa->delete();

        return redirect()->route('admin.mahasiswa.index')->with('success', 'Data Mahasiswa berhasil dihapus.');
    }

    // Dosen
    public function dosenIndex()
    {
        $dosen = \App\Models\Dosen::all();
        return view('admin.dosen.index', compact('dosen'));
    }

    public function dosenCreate()
    {
        return view('admin.dosen.create');
    }

    public function dosenStore(Request $request)
    {
        $request->validate([
            'NIP' => 'required|unique:dosen,NIP',
            'Nama' => 'required',
            'email' => 'required|email|unique:users,email',
        ]);

        $user = \App\Models\User::create([
            'name' => $request->Nama,
            'email' => $request->email,
            'password' => bcrypt($request->NIP),
            'role' => 'dosen',
        ]);

        \App\Models\Dosen::create([
            'NIP' => $request->NIP,
            'Nama' => $request->Nama,
            'Alamat' => $request->Alamat,
            'Nohp' => $request->Nohp,
            'user_id' => $user->id,
        ]);

        return redirect()->route('admin.dosen.index')->with('success', 'Data Dosen berhasil ditambahkan.');
    }

    public function dosenEdit($nip)
    {
        $dosen = \App\Models\Dosen::findOrFail($nip);
        return view('admin.dosen.edit', compact('dosen'));
    }

    public function dosenUpdate(Request $request, $nip)
    {
        $dosen = \App\Models\Dosen::findOrFail($nip);
        $dosen->update($request->all());

        $user = \App\Models\User::find($dosen->user_id);
        $user->update(['name' => $request->Nama]);

        return redirect()->route('admin.dosen.index')->with('success', 'Data Dosen berhasil diperbarui.');
    }

    public function dosenDestroy($nip)
    {
        $dosen = \App\Models\Dosen::findOrFail($nip);
        \App\Models\User::destroy($dosen->user_id);
        $dosen->delete();

        return redirect()->route('admin.dosen.index')->with('success', 'Data Dosen berhasil dihapus.');
    }

    // Matakuliah
    public function matakuliahIndex()
    {
        $matakuliah = \App\Models\Matakuliah::all();
        return view('admin.matakuliah.index', compact('matakuliah'));
    }

    public function matakuliahCreate()
    {
        return view('admin.matakuliah.create');
    }

    public function matakuliahStore(Request $request)
    {
        \App\Models\Matakuliah::create($request->all());
        return redirect()->route('admin.matakuliah.index')->with('success', 'Data Mata Kuliah berhasil ditambahkan.');
    }

    public function matakuliahEdit($kode)
    {
        $mk = \App\Models\Matakuliah::findOrFail($kode);
        return view('admin.matakuliah.edit', compact('mk'));
    }

    public function matakuliahUpdate(Request $request, $kode)
    {
        $mk = \App\Models\Matakuliah::findOrFail($kode);
        $mk->update($request->all());
        return redirect()->route('admin.matakuliah.index')->with('success', 'Data Mata Kuliah berhasil diperbarui.');
    }

    public function matakuliahDestroy($kode)
    {
        \App\Models\Matakuliah::destroy($kode);
        return redirect()->route('admin.matakuliah.index')->with('success', 'Data Mata Kuliah berhasil dihapus.');
    }

    // Ruang
    public function ruangIndex()
    {
        $ruang = \App\Models\Ruang::all();
        return view('admin.ruang.index', compact('ruang'));
    }

    public function ruangStore(Request $request)
    {
        \App\Models\Ruang::create($request->all());
        return redirect()->route('admin.ruang.index')->with('success', 'Data Ruang berhasil ditambahkan.');
    }

    public function ruangDestroy($id)
    {
        \App\Models\Ruang::destroy($id);
        return redirect()->route('admin.ruang.index')->with('success', 'Data Ruang berhasil dihapus.');
    }

    // Golongan
    public function golonganIndex()
    {
        $golongan = \App\Models\Golongan::all();
        return view('admin.golongan.index', compact('golongan'));
    }

    public function golonganStore(Request $request)
    {
        \App\Models\Golongan::create($request->all());
        return redirect()->route('admin.golongan.index')->with('success', 'Data Golongan berhasil ditambahkan.');
    }

    public function golonganDestroy($id)
    {
        \App\Models\Golongan::destroy($id);
        return redirect()->route('admin.golongan.index')->with('success', 'Data Golongan berhasil dihapus.');
    }

    // Jadwal
    public function jadwalIndex()
    {
        $jadwal = \App\Models\JadwalAkademik::with(['matakuliah', 'ruang', 'golongan'])->get();
        return view('admin.jadwal.index', compact('jadwal'));
    }

    public function jadwalCreate()
    {
        $matakuliah = \App\Models\Matakuliah::all();
        $ruang = \App\Models\Ruang::all();
        $golongan = \App\Models\Golongan::all();
        return view('admin.jadwal.create', compact('matakuliah', 'ruang', 'golongan'));
    }

    public function jadwalStore(Request $request)
    {
        \App\Models\JadwalAkademik::create($request->all());
        return redirect()->route('admin.jadwal.index')->with('success', 'Jadwal berhasil ditambahkan.');
    }

    public function jadwalEdit($id)
    {
        $jadwal = \App\Models\JadwalAkademik::findOrFail($id);
        $matakuliah = \App\Models\Matakuliah::all();
        $ruang = \App\Models\Ruang::all();
        $golongan = \App\Models\Golongan::all();
        return view('admin.jadwal.edit', compact('jadwal', 'matakuliah', 'ruang', 'golongan'));
    }

    public function jadwalUpdate(Request $request, $id)
    {
        $jadwal = \App\Models\JadwalAkademik::findOrFail($id);
        $jadwal->update($request->all());
        return redirect()->route('admin.jadwal.index')->with('success', 'Jadwal berhasil diperbarui.');
    }

    public function jadwalDestroy($id)
    {
        \App\Models\JadwalAkademik::destroy($id);
        return redirect()->route('admin.jadwal.index')->with('success', 'Jadwal berhasil dihapus.');
    }

    // Pengampu
    public function pengampuIndex()
    {
        $pengampu = \App\Models\Pengampu::with(['matakuliah', 'dosen'])->get();
        return view('admin.pengampu.index', compact('pengampu'));
    }

    public function pengampuCreate()
    {
        $matakuliah = \App\Models\Matakuliah::all();
        $dosen = \App\Models\Dosen::all();
        return view('admin.pengampu.create', compact('matakuliah', 'dosen'));
    }

    public function pengampuStore(Request $request)
    {
        \App\Models\Pengampu::create($request->all());
        return redirect()->route('admin.pengampu.index')->with('success', 'Dosen Pengampu berhasil ditambahkan.');
    }

    public function pengampuEdit($id)
    {
        $pengampu = \App\Models\Pengampu::findOrFail($id);
        $matakuliah = \App\Models\Matakuliah::all();
        $dosen = \App\Models\Dosen::all();
        return view('admin.pengampu.edit', compact('pengampu', 'matakuliah', 'dosen'));
    }

    public function pengampuUpdate(Request $request, $id)
    {
        $pengampu = \App\Models\Pengampu::findOrFail($id);
        $pengampu->update($request->all());
        return redirect()->route('admin.pengampu.index')->with('success', 'Dosen Pengampu berhasil diperbarui.');
    }

    public function pengampuDestroy($id)
    {
        \App\Models\Pengampu::destroy($id);
        return redirect()->route('admin.pengampu.index')->with('success', 'Dosen Pengampu berhasil dihapus.');
    }

    // KRS
    public function krsIndex()
    {
        $krs = \App\Models\KRS::with(['mahasiswa', 'matakuliah'])->get();
        return view('admin.krs.index', compact('krs'));
    }

    public function krsCreate()
    {
        $mahasiswa = \App\Models\Mahasiswa::all();
        $matakuliah = \App\Models\Matakuliah::all();
        return view('admin.krs.create', compact('mahasiswa', 'matakuliah'));
    }

    public function krsStore(Request $request)
    {
        \App\Models\KRS::create($request->all());
        return redirect()->route('admin.krs.index')->with('success', 'Data KRS berhasil ditambahkan.');
    }

    public function krsEdit($id)
    {
        $krs = \App\Models\KRS::findOrFail($id);
        $mahasiswa = \App\Models\Mahasiswa::all();
        $matakuliah = \App\Models\Matakuliah::all();
        return view('admin.krs.edit', compact('krs', 'mahasiswa', 'matakuliah'));
    }

    public function krsUpdate(Request $request, $id)
    {
        $krs = \App\Models\KRS::findOrFail($id);
        $krs->update($request->all());
        return redirect()->route('admin.krs.index')->with('success', 'Data KRS berhasil diperbarui.');
    }

    public function krsDestroy($id)
    {
        \App\Models\KRS::destroy($id);
        return redirect()->route('admin.krs.index')->with('success', 'Data KRS berhasil dihapus.');
    }

    // Presensi
    public function presensiIndex()
    {
        $presensi = \App\Models\PresensiAkademik::with(['mahasiswa', 'matakuliah'])->get();
        return view('admin.presensi.index', compact('presensi'));
    }

    public function presensiCreate()
    {
        $mahasiswa = \App\Models\Mahasiswa::all();
        $matakuliah = \App\Models\Matakuliah::all();
        return view('admin.presensi.create', compact('mahasiswa', 'matakuliah'));
    }

    public function presensiStore(Request $request)
    {
        \App\Models\PresensiAkademik::create($request->all());
        return redirect()->route('admin.presensi.index')->with('success', 'Data Presensi berhasil ditambahkan.');
    }

    public function presensiEdit($id)
    {
        $presensi = \App\Models\PresensiAkademik::findOrFail($id);
        $mahasiswa = \App\Models\Mahasiswa::all();
        $matakuliah = \App\Models\Matakuliah::all();
        return view('admin.presensi.edit', compact('presensi', 'mahasiswa', 'matakuliah'));
    }

    public function presensiUpdate(Request $request, $id)
    {
        $presensi = \App\Models\PresensiAkademik::findOrFail($id);
        $presensi->update($request->all());
        return redirect()->route('admin.presensi.index')->with('success', 'Data Presensi berhasil diperbarui.');
    }

    public function presensiDestroy($id)
    {
        \App\Models\PresensiAkademik::destroy($id);
        return redirect()->route('admin.presensi.index')->with('success', 'Data Presensi berhasil dihapus.');
    }

    // Laporan
    public function laporanPresensi()
    {
        $presensi = \App\Models\PresensiAkademik::with(['mahasiswa', 'matakuliah'])->get();
        return view('admin.laporan.presensi', compact('presensi'));
    }

    public function laporanJadwal()
    {
        $jadwal = \App\Models\JadwalAkademik::with(['matakuliah', 'ruang', 'golongan'])->get();
        return view('admin.laporan.jadwal', compact('jadwal'));
    }

    public function laporanKRS()
    {
        $krs = \App\Models\KRS::with(['mahasiswa', 'matakuliah'])->get();
        return view('admin.laporan.krs', compact('krs'));
    }
}
