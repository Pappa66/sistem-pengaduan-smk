<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    protected $table = 'kategori'; // Paksa Laravel pakai nama 'kategori'
    protected $primaryKey = 'id_kategori';
    protected $fillable = ['nama_kategori'];
}
