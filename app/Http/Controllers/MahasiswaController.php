<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mahasiswa;
use App\Models\Matakuliah;
use App\Models\KRS;
use App\Models\JadwalAkademik;
use App\Models\PresensiAkademik;
use App\Models\Pengampu;
use App\Models\Ruang;
use Illuminate\Support\Facades\Auth;

class MahasiswaController extends Controller
{
    public function dashboard()
    {
        $mahasiswa = Mahasiswa::where('user_id', Auth::id())->first();
        return view('mahasiswa.beranda-mahasiswa', compact('mahasiswa'));
    }

    public function profile()
    {
        $mahasiswa = Mahasiswa::with('golongan')->where('user_id', Auth::id())->first();
        return view('mahasiswa.profile', compact('mahasiswa'));
    }

    public function krsIndex()
    {
        $mahasiswa = Mahasiswa::where('user_id', Auth::id())->first();
        // Get courses already taken
        $takenMkIds = KRS::where('NIM', $mahasiswa->NIM)->pluck('Kode_mk')->toArray();
        // Get available courses for student's current semester (or all if not restricted)
        $matakuliah = Matakuliah::whereNotIn('Kode_mk', $takenMkIds)->get();
        
        return view('mahasiswa.krs.index', compact('mahasiswa', 'matakuliah'));
    }

    public function krsStore(Request $request)
    {
        $mahasiswa = Mahasiswa::where('user_id', Auth::id())->first();
        
        KRS::create([
            'NIM' => $mahasiswa->NIM,
            'Kode_mk' => $request->Kode_mk
        ]);

        return redirect()->route('mahasiswa.krs.my')->with('success', 'Mata kuliah berhasil ditambahkan ke KRS.');
    }

    public function myKrs()
    {
        $mahasiswa = Mahasiswa::where('user_id', Auth::id())->first();
        $krs = KRS::with('matakuliah')->where('NIM', $mahasiswa->NIM)->get();
        return view('mahasiswa.krs.my', compact('krs'));
    }

    public function jadwal()
    {
        $mahasiswa = Mahasiswa::where('user_id', Auth::id())->first();
        $takenMkIds = KRS::where('NIM', $mahasiswa->NIM)->pluck('Kode_mk')->toArray();
        
        // Schedule based on taken courses and student's class (id_Gol)
        $jadwal = JadwalAkademik::with(['matakuliah', 'ruang', 'golongan'])
            ->whereIn('Kode_mk', $takenMkIds)
            ->where('id_Gol', $mahasiswa->id_Gol)
            ->get();

        return view('mahasiswa.jadwal', compact('jadwal'));
    }

    public function ruang()
    {
        $ruang = Ruang::all();
        return view('mahasiswa.ruang', compact('ruang'));
    }

    public function dosen()
    {
        $mahasiswa = Mahasiswa::where('user_id', Auth::id())->first();
        $takenMkIds = KRS::where('NIM', $mahasiswa->NIM)->pluck('Kode_mk')->toArray();
        
        $pengampu = Pengampu::with(['matakuliah', 'dosen'])
            ->whereIn('Kode_mk', $takenMkIds)
            ->get();

        return view('mahasiswa.dosen', compact('pengampu'));
    }

    public function presensiIndex()
    {
        $mahasiswa = Mahasiswa::where('user_id', Auth::id())->first();
        $takenMkIds = KRS::where('NIM', $mahasiswa->NIM)->pluck('Kode_mk')->toArray();
        $matakuliah = Matakuliah::whereIn('Kode_mk', $takenMkIds)->get();

        return view('mahasiswa.presensi.index', compact('matakuliah'));
    }

    public function presensiStore(Request $request)
    {
        $mahasiswa = Mahasiswa::where('user_id', Auth::id())->first();
        
        PresensiAkademik::create([
            'NIM' => $mahasiswa->NIM,
            'Kode_mk' => $request->Kode_mk,
            'hari' => date('l'), // or translated
            'tanggal' => date('Y-m-d'),
            'status_kehadiran' => 'Hadir'
        ]);

        return redirect()->route('mahasiswa.presensi.history')->with('success', 'Presensi berhasil dicatat.');
    }

    public function presensiHistory()
    {
        $mahasiswa = Mahasiswa::where('user_id', Auth::id())->first();
        $history = PresensiAkademik::with('matakuliah')->where('NIM', $mahasiswa->NIM)->get();
        return view('mahasiswa.presensi.history', compact('history'));
    }
}
