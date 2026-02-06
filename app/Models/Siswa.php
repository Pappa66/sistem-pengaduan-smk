<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    protected $table = 'siswa'; // Paksa Laravel pakai nama 'siswa'
    protected $primaryKey = 'nis';
    public $incrementing = false;
    protected $fillable = ['nis', 'nama', 'username', 'password', 'kelas', 'telp'];
}