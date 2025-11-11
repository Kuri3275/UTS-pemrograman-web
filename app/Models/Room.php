<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    use HasFactory;

    // Kolom yang boleh diisi mass-assignment
    protected $fillable = [
        'nama_ruangan',
        'lokasi',
        'kapasitas',
        'tipe_ruangan',
        'status'
    ];
}
