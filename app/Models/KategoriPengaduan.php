<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class KategoriPengaduan extends Model
{
    use HasFactory;
        protected $fillable = [
        'namakategori', 
        'deskripsi',
        
        ];
        protected $table = 'kategoripengaduan';
        // Relasi dengan model Pengaduan
        public function pengaduan()
        {
            return $this-> hasMany('Pengaduan', 'kategori_id', 'id');
        }   
}
