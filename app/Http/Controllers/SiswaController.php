<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Kategori;
use App\Models\InputAspirasi;
use App\Models\Aspirasi;

class SiswaController extends Controller
{
    // 1. Fungsi Menampilkan Dashboard Siswa
    public function index()
    {
        // Ambil data kategori untuk form pilihan dropdown
        $kategoris = Kategori::all();
        
        // Ambil NIS siswa yang sedang login
        $nis = Auth::guard('siswa')->user()->nis;

        // Ambil riwayat laporan khusus untuk siswa ini
        $riwayat = InputAspirasi::where('input_aspirasis.nis', $nis)
                    ->join('aspirasis', 'input_aspirasis.id_pelaporan', '=', 'aspirasis.id_pelaporan')
                    ->select('input_aspirasis.*', 'aspirasis.status', 'aspirasis.feedback')
                    ->orderBy('input_aspirasis.created_at', 'desc')
                    ->get();

        return view('siswa.dashboard', compact('kategoris', 'riwayat'));
    }

    // 2. Fungsi Menyimpan Aspirasi Baru (DENGAN LOGIKA FOTO)
    public function store(Request $request)
    {
        // 1. Validasi input (Kita tambahkan aturan untuk 'foto')
        $request->validate([
            'id_kategori' => 'required',
            'lokasi' => 'required',
            'ket' => 'required',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // Boleh kosong, harus gambar, max 2MB
        ]);

        // 2. Logika Menyimpan File Foto
        $namaFoto = null; // Nilai default kosong jika siswa tidak mengunggah foto
        if ($request->hasFile('foto')) {
            // File akan disimpan di folder storage/app/public/foto_aspirasi
            $namaFoto = $request->file('foto')->store('foto_aspirasi', 'public');
        }

        // 3. Simpan data ke tabel input_aspirasis
        $input = InputAspirasi::create([
            'nis' => Auth::guard('siswa')->user()->nis,
            'id_kategori' => $request->id_kategori,
            'lokasi' => $request->lokasi,
            'ket' => $request->ket,
            'foto' => $namaFoto, // Masukkan path/nama foto ke database
        ]);

        // 4. Otomatis buatkan status "Menunggu" di tabel aspirasis
        Aspirasi::create([
            'id_pelaporan' => $input->id_pelaporan,
            'id_kategori' => $request->id_kategori,
            'status' => 'Menunggu',
            'feedback' => '0', 
        ]);

        // Kembalikan ke halaman sebelumnya dengan pesan sukses
        return redirect()->back()->with('success', 'Aspirasi dan Foto berhasil dikirim!');
    }
}