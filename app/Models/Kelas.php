<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    protected $table = 'kelas';
    protected $fillable = ['nama_kelas'];
    public $timestamps = false;

    // ✅ RELASI KE SISWA
    public function siswa()
    {
        return $this->hasMany(Siswa::class, 'kelas_id');
    }
}
