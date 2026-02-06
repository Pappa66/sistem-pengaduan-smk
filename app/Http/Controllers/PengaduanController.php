<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Pengaduan;
use Illuminate\Http\Request;

class PengaduanController extends Controller
{
    public function index()
    {
        // 1. Ambil data kategori untuk dropdown form
        $kategoris = Kategori::all();

        // 2. Ambil riwayat laporan milik siswa yang sedang login
        $pengaduans = Pengaduan::where('nis', session('siswa')->nis)
            ->latest()
            ->get();

        // 3. Kirim kedua variabel ke view
        return view('siswa.dashboard', compact('kategoris', 'pengaduans'));
    }

    public function store(Request $request) {   
    $path = $request->file('foto') ? $request->file('foto')->store('pengaduan', 'public') : null;

    // Validasi input
        $request->validate([
            'id_kategori' => 'required',
            'lokasi' => 'required',
            'isi_laporan' => 'required',
        ]);

    // Simpan ke database
    Pengaduan::create([
        'tgl_pengaduan' => now(),
        'nis' => session('siswa')->nis,
        'id_kategori' => $request->id_kategori,
        'lokasi' => $request->lokasi,
        'isi_laporan' => $request->isi_laporan,
        'foto' => $path,
        'status' => '0',
    ]);
        
    return redirect()->back()->with('success', 'Laporan berhasil dikirim, Tuan!');
    
    }
}