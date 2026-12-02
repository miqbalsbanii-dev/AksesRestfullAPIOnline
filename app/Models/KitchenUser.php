<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KitchenUser extends Model
{
    protected $table = 'tbl_user';

    protected $fillable = [
        'nama',
        'tanggal_lahir',
        'jenis_kelamin',
        'nomor_hp',
        'alamat',
        'email',
        'password',
        'gambar',
    ];

    protected $casts = [
        'id' => 'integer',
    ];
}
