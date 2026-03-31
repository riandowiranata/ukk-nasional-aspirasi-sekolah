<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable; 

class Siswa extends Authenticatable 
{
    use HasFactory;

    protected $table = 'siswas';
    protected $primaryKey = 'nis';
    public $incrementing = false; // Karena NIS bukan auto-increment
    
    protected $fillable = ['nis', 'kelas', 'password'];
}