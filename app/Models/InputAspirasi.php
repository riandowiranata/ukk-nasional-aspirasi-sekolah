<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InputAspirasi extends Model
{
    use HasFactory;

    // 1. Beritahu nama tabel aslinya
    protected $table = 'input_aspirasis'; 

    // 2. Beritahu nama Primary Key-nya (Bukan 'id')
    protected $primaryKey = 'id_pelaporan'; 

    // 3. Daftarkan kolom yang boleh diisi (Mass Assignment)
    protected $fillable = [
        'nis', 
        'id_kategori', 
        'lokasi', 
        'ket',
        'foto'
    ];
}
