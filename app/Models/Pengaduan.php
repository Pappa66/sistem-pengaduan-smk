<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengaduan extends Model
{
    use HasFactory;

    // Memberitahu Laravel nama tabel yang benar
    protected $table = 'pengaduan';

    // Memberitahu Laravel Primary Key yang benar
    protected $primaryKey = 'id_pengaduan';

    // Mengizinkan semua kolom diisi (Mass Assignment)
    protected $guarded = [];

    /**
     * RELASI: Pengaduan ini milik (belongsTo) seorang Siswa.
     */
    public function siswa()
    {
        // Parameter: Model, Foreign Key di tabel pengaduan, Owner Key di tabel siswa
        return $this->belongsTo(Siswa::class, 'nis', 'nis');
    }

    /**
     * RELASI: Pengaduan ini memiliki (belongsTo) satu Kategori.
     */
    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id_kategori');
    }

    /**
     * RELASI: Pengaduan ini memiliki (hasOne) satu Tanggapan.
     */
    public function tanggapan()
    {
        // Satu pengaduan biasanya hanya punya satu tanggapan final di UKK
        return $this->hasOne(Tanggapan::class, 'id_pengaduan', 'id_pengaduan');
    }
}