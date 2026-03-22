<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Penilaian extends Model
{
    use HasFactory;

    protected $table = 'penilaian';
    protected $fillable = ['kelas_id', 'user_id', 'tanggal_penilaian', 'foto_bukti', 'total_skor'];

    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function detailPenilaian()
    {
        return $this->hasMany(DetailPenilaian::class);
    }
}
