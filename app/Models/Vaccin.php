<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vaccin extends Model
{
    protected $table ='vaccins';
    protected $primaryKey = 'id_vaccin';
    public $incrementing = true;
    public $timestamps = true;
    protected $fillable =[
        'id_vaccin',
        'label_vaccin',
        'prix_vaccin'
    ];
    protected $casts =[
        'prix_vaccin'=>'decimal:2'
    ];

   
}
