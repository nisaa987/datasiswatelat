<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    protected $table = 'siswas';
    protected $fillable = ['nama', 'nis', 'kelas_id'];
public $timestamps = false;

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    public function keterlambatan()
    {
        return $this->hasMany(Keterlambatan::class, 'siswa_id');
    }
}
