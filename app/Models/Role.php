<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
   protected $table = 'roles';
   protected $primaryKey = 'id_role';
   public $incrementing = true;
   protected $fillable = [
    'id_role',
    'label'
   ];
}
