<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Dosen;
use App\Models\Pengampu;
use App\Models\JadwalAkademik;
use App\Models\KRS;
use App\Models\Mahasiswa;
use App\Models\PresensiAkademik;
use App\Models\Ruang;
use Illuminate\Support\Facades\Auth;

class DosenController extends Controller
{
    public function dashboard()
    {
        $dosen = Dosen::where('user_id', Auth::id())->first();
        $totalMatakuliah = Pengampu::where('NIP', $dosen->NIP)->count();
        
        $takenMkIds = Pengampu::where('NIP', $dosen->NIP)->pluck('Kode_mk')->toArray();
        $totalMahasiswa = KRS::whereIn('Kode_mk', $takenMkIds)->distinct('NIM')->count();

        return view('dosen.beranda-dosen', compact('dosen', 'totalMatakuliah', 'totalMahasiswa'));
    }

    public function jadwal()
    {
        $dosen = Dosen::where('user_id', Auth::id())->first();
        $takenMkIds = Pengampu::where('NIP', $dosen->NIP)->pluck('Kode_mk')->toArray();
        
        $jadwal = JadwalAkademik::with(['matakuliah', 'ruang', 'golongan'])
            ->whereIn('Kode_mk', $takenMkIds)
            ->get();

        return view('dosen.jadwal', compact('jadwal'));
    }

    public function matakuliah()
    {
        $dosen = Dosen::where('user_id', Auth::id())->first();
        $pengampu = Pengampu::with('matakuliah')->where('NIP', $dosen->NIP)->get();
        return view('dosen.matakuliah', compact('pengampu'));
    }

    public function mahasiswa($kode_mk)
    {
        $matakuliah = \App\Models\Matakuliah::where('Kode_mk', $kode_mk)->first();
        $mahasiswa = KRS::with('mahasiswa.golongan')->where('Kode_mk', $kode_mk)->get();
        return view('dosen.mahasiswa', compact('mahasiswa', 'matakuliah'));
    }

    public function presensiIndex()
    {
        $dosen = Dosen::where('user_id', Auth::id())->first();
        $pengampu = Pengampu::with('matakuliah')->where('NIP', $dosen->NIP)->get();
        return view('dosen.presensi.index', compact('pengampu'));
    }

    public function presensiManage($kode_mk)
    {
        $matakuliah = \App\Models\Matakuliah::where('Kode_mk', $kode_mk)->first();
        $mahasiswa = KRS::with('mahasiswa')->where('Kode_mk', $kode_mk)->get();
        $presensi = PresensiAkademik::where('Kode_mk', $kode_mk)
            ->where('tanggal', date('Y-m-d'))
            ->get()
            ->keyBy('NIM');

        return view('dosen.presensi.manage', compact('mahasiswa', 'matakuliah', 'presensi'));
    }

    public function presensiStore(Request $request)
    {
        $kode_mk = $request->Kode_mk;
        $tanggal = date('Y-m-d');
        $hari = date('l'); // Need translation usually
        
        foreach ($request->kehadiran as $nim => $status) {
            PresensiAkademik::updateOrCreate(
                ['NIM' => $nim, 'Kode_mk' => $kode_mk, 'tanggal' => $tanggal],
                ['status_kehadiran' => $status, 'hari' => $hari]
            );
        }

        return redirect()->back()->with('success', 'Presensi mahasiswa berhasil diperbarui.');
    }

    public function ruang()
    {
        $ruang = Ruang::all();
        $jadwal = JadwalAkademik::with(['matakuliah', 'ruang', 'golongan'])->get();
        return view('dosen.ruang', compact('ruang', 'jadwal'));
    }
}
