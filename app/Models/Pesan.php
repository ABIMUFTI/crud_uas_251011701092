<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesan extends Model
{
    protected $fillable = [
        'nama',
        'kontak',
        'kegiatan_diminati',
        'pesan',
    ];
}