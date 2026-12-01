<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Users extends Model
{
    protected $table = 'User';
    protected $primaryKey = 'id_user';
    public $incrementing = true;
    protected $fillable = [
        'id_user',
        'nom_user',
        'phone_user',
        'email_user',
        'sexe_user',
        'login_user',
        'pwd_user',
        'statut_user'
    ];

    public function roles()
    {

        return $this->belongsToMany(user::class, 'user_role', 'id_user', 'id_role');
        
    }
}
