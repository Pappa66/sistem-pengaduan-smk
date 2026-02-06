<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tanggapan extends Model
{
    use HasFactory;

    // Nama tabel sesuai SQL
    protected $table = 'tanggapan';

    // Primary key sesuai SQL
    protected $primaryKey = 'id_tanggapan';

    protected $guarded = [];

    /**
     * RELASI: Tanggapan ini milik (belongsTo) sebuah Pengaduan.
     */
    public function pengaduan()
    {
        return $this->belongsTo(Pengaduan::class, 'id_pengaduan', 'id_pengaduan');
    }

    /**
     * RELASI: Tanggapan ini dibuat oleh (belongsTo) seorang Petugas.
     */
    public function petugas()
    {
        return $this->belongsTo(Petugas::class, 'id_petugas', 'id_petugas');
    }
}