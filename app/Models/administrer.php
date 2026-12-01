<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class administrer extends Model
{
    protected $table='administrer';
    protected $incrementing = false;
    protected $fillable = [
        'id_bloc',
        'id_vaccin'
    ];
}
