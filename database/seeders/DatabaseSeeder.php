<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;
use App\Models\Siswa;
use App\Models\Kategori;
use App\Models\InputAspirasi;
use App\Models\Aspirasi;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Admin::create([
            'username' => 'admin_sekolah',
            'password' => Hash::make('admin123'), // Keamanan: Password di-hash
        ]);

        // 2. Data Siswa (Untuk Login Simulasi)
        Siswa::create([
            'nis' => 12345678,
            'kelas' => 'XII RPL 1',
            'password' => Hash::make('siswa123'),
        ]);

        Siswa::create([
            'nis' => 87654321,
            'kelas' => 'XII TKJ 2',
            'password' => Hash::make('siswa123'),
        ]);

        // 3. Data Kategori (Sesuai Kebutuhan Sarana Sekolah)
        $kategori1 = Kategori::create(['ket_kategori' => 'Kebersihan']);
        $kategori2 = Kategori::create(['ket_kategori' => 'Fasilitas Belajar']);
        $kategori3 = Kategori::create(['ket_kategori' => 'Keamanan']);

        // 4. Data Contoh Pengaduan (Agar saat login Admin sudah ada data yang tampil)
        $laporan = InputAspirasi::create([
            'nis' => 12345678,
            'id_kategori' => $kategori2->id_kategori,
            'lokasi' => 'Ruang Lab RPL',
            'ket' => 'Kursi komputer ada yang patah di barisan belakang.',
        ]);

        // 5. Data Status & Feedback (Relasi ke Input Aspirasi)
        Aspirasi::create([
            'id_pelaporan' => $laporan->id_pelaporan,
            'status' => 'Menunggu',
            'id_kategori' => $kategori2->id_kategori,
            'feedback' => 0, // Mengikuti ERD int(5)
        ]);
    }
}
