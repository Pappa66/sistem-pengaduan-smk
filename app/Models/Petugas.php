<?php

namespace App\Models;

use Filament\Models\Contracts\HasName; // 1. Import Contract ini
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Petugas extends Authenticatable implements HasName // 2. Tambahkan implements HasName
{
    use Notifiable;

    protected $table = 'petugas';
    protected $primaryKey = 'id_petugas';

    protected $fillable = [
        'nama_petugas', 
        'username', 
        'password', 
        'telp', 
        'level'
    ];

    protected $hidden = [
        'password',
    ];

    // 3. Tambahkan fungsi ini agar Filament tidak bingung lagi
    public function getFilamentName(): string
    {
        return $this->nama_petugas;
    }
}