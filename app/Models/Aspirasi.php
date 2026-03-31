<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Aspirasi extends Model
{
    use HasFactory;

    // 1. Beritahu nama tabel aslinya
    protected $table = 'aspirasis'; 

    // 2. Beritahu nama Primary Key-nya
    protected $primaryKey = 'id_aspirasi'; 

    // 3. Daftarkan kolom yang boleh diisi
    protected $fillable = [
        'id_pelaporan', 
        'status', 
        'id_kategori', 
        'feedback'
    ];
}
