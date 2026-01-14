<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class siswa extends Model
{
    protected $table = "table_pendaftaran";
    protected $fillable = [
        'nama', 
        'email', 
        'no_telp'
    ];
}
