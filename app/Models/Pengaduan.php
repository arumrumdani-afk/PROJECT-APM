<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengaduan extends Model
{
    use HasFactory;
    protected $illable = ['masyarakat_id', 'kategori_id', 'tanggal_pengaduan', 'isi_pengaduan', 'foto', 'status'];
    protected $table = 'pengaduan';

    // Nilai balikan relasi ke tabel KategoriPengaduan
    public function kategoripengaduan()
    {
        return $this->belongsTo('kategoripengaduan', 'kategori_id', 'id');
    }
    // Relasi ke Tanggapan
    public function tanggapan() 
    {
        return $this->hasMany('Tanggapan', 'pengaduan_id', 'id');
    }   
    // Nilai balik relasi ke tabel User
    public function user()
    {
        return $this->belongsTo('Users', 'masyarakat_id', 'id');
    }
}