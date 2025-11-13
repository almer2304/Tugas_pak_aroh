<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    use HasFactory;

    protected $table = 'siswa';
    protected $primaryKey = 'nis';
    public $incrementing = false;
    // Hapus $timestamps = false karena kita pakai timestamps

    protected $fillable = [
        'nis',
        'namasiswa',
        'jk',
        'alamat',
        'tanggallahir',
        'foto',
    ];
}