<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tanggapan extends Model
{
    use HasFactory;
    protected $fillable = ['users_id', 'pengaduan_id', 'tanggal_tanggapan', 'tanggapan'];
    protected $table = 'tanggapan';
    // Nilai balikan relasi ke tabel Pengaduan
    public function pengaduan()
    {        
        return $this->belongsTo('Pengaduan', 'pengaduan_id', 'id');
    }
    //Relasi ke tabel User
    public function user()
    {
        return $this->belongsTo('Users', 'users_id', 'id');
    }
}
