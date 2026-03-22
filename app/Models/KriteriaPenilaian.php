<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class KriteriaPenilaian extends Model
{
    use HasFactory;

    protected $table = 'kriteria_penilaian';
    protected $fillable = ['nama_kriteria', 'bobot'];

    public function detailPenilaian()
    {
        return $this->hasMany(DetailPenilaian::class, 'kriteria_id');
    }
}
