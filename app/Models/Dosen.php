<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dosen extends Model
{
    protected $table = 'dosen';
    protected $primaryKey = 'NIP';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'NIP',
        'Nama',
        'Alamat',
        'Nohp',
        'user_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
