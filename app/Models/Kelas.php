<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes; // Jika pakai soft delete

class Kelas extends Model
{
    use HasFactory;
    // use SoftDeletes; // Uncomment jika pakai soft delete

    protected $table = 'kelas';
    protected $fillable = ['nama_kelas', 'jurusan', 'tahun_ajaran'];

    /**
     * Relasi ke penilaian
     */
    public function penilaian()
    {
        return $this->hasMany(Penilaian::class, 'kelas_id');
    }

    /**
     * Relasi ke detail penilaian (jika perlu)
     */
    public function detailPenilaian()
    {
        return $this->hasManyThrough(DetailPenilaian::class, Penilaian::class);
    }
}
