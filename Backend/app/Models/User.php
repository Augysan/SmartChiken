<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;


class User extends  Authenticatable implements JWTSubject
{
    use 
    HasApiTokens, 

    HasFactory, 
    Notifiable;

    protected $table = 'user';

    protected $primaryKey = 'id_user';

    protected $authPasswordName = 'password_user';

    protected $fillable = [
        'nom_user',
        'prenom_user',
        'email_user',
        'phone_user',
        'sexe',
        'login_user',
        'statut_user',
        'password_user',
    ];

    protected $attributes = [
        'statut_user' => 'ACTIF',
    ];
    //ceci evite que le mot de passe soit renvoyé ouvertement dans les reponses JSON
    protected $hidden = [
        'password_user',
    ];

    protected function casts(): array
    {
        return [
            'password_user' => 'hashed',// hache automatiquement a l'enregistrement
        ];
    }

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Roles::class, 'role_user', 'id_user', 'id_role')->withTimestamps();
    }

    public function produits(): HasMany
    {
        return $this->hasMany(Produits::class, 'id_user');
    }

    public function commandes(): HasMany
    {
        return $this->hasMany(Commandes::class, 'id_user');
    }

        //libellés des roles
    public function nomsDesRoles(): array
    {
        return $this->roles->pluck('label')->all();
    }

    public function aUnRole(string ...$roles): bool
    {
        return $this->roles()->whereIn('label', $roles)->exists();
    }
    public function getJWTIdentifier()
{
    return $this->getKey();
}

public function getJWTCustomClaims(): array
{
    return ['roles'=> $this->nomsDesRoles()];
}
}
