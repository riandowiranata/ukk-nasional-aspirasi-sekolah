<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\InputAspirasi;
use App\Models\Aspirasi;
use App\Models\Kategori; // Tambahkan ini untuk memanggil data kategori di filter

class AdminController extends Controller
{
    // 1. Menampilkan semua daftar aspirasi dengan FITUR FILTER
    public function index(Request $request)
    {
        // A. Siapkan Query Dasar (Join tabel)
        $query = InputAspirasi::join('aspirasis', 'input_aspirasis.id_pelaporan', '=', 'aspirasis.id_pelaporan')
            ->join('kategoris', 'input_aspirasis.id_kategori', '=', 'kategoris.id_kategori')
            ->join('siswas', 'input_aspirasis.nis', '=', 'siswas.nis')
            ->select(
                'input_aspirasis.*', 
                'aspirasis.id_aspirasi', 
                'aspirasis.status', 
                'aspirasis.feedback', 
                'kategoris.ket_kategori', 
                'siswas.kelas'
            );

        // B. Logika Filter Pencarian
        
        // Filter Per Tanggal
        if ($request->filled('tanggal')) {
            $query->whereDate('input_aspirasis.created_at', $request->tanggal);
        }

        // Filter Per Bulan (Input dari form formatnya YYYY-MM)
        if ($request->filled('bulan')) {
            $tahun = substr($request->bulan, 0, 4);
            $bulan = substr($request->bulan, 5, 2);
            $query->whereYear('input_aspirasis.created_at', $tahun)
                  ->whereMonth('input_aspirasis.created_at', $bulan);
        }

        // Filter Per Siswa (Berdasarkan NIS)
        if ($request->filled('nis')) {
            $query->where('input_aspirasis.nis', 'like', '%' . $request->nis . '%');
        }

        // Filter Per Kategori
        if ($request->filled('id_kategori')) {
            $query->where('input_aspirasis.id_kategori', $request->id_kategori);
        }

        // C. Eksekusi Query dan urutkan dari yang terbaru
        $aspirasis = $query->orderBy('input_aspirasis.created_at', 'desc')->get();

        // Ambil data kategori untuk dropdown form filter
        $kategoris = Kategori::all();

        return view('admin.dashboard', compact('aspirasis', 'kategoris'));
    }

    // 2. Fungsi untuk Admin memperbarui status dan feedback
    public function update(Request $request, $id_aspirasi)
    {
        $request->validate([
            'status' => 'required',
            'feedback' => 'required'
        ]);

        Aspirasi::where('id_aspirasi', $id_aspirasi)->update([
            'status' => $request->status,
            'feedback' => $request->feedback
        ]);

        return redirect()->back()->with('success', 'Status dan Feedback berhasil diperbarui!');
    }
}