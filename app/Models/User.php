<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Hash;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'utilisateur';  
    protected $primaryKey = 'id_user';  
    public $timestamps = false;        

    protected $fillable = [
        'Nom',
        'Prenom',
        'Email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // 🔥 Dire à Laravel que la clé primaire s'appelle "id_user"
    public function getAuthIdentifierName()
    {
        return 'id_user';
    }

    // 🔥 Accessor pour que $user->email fonctionne (redirige vers Email)
    public function getEmailAttribute()
    {
        return $this->attributes['Email'] ?? null;
    }

    // 🔥 Mutator pour que $user->email = "..." fonctionne
    public function setEmailAttribute($value)
    {
        $this->attributes['Email'] = $value;
    }

    // 🔥 Accessor pour name
    public function getNameAttribute()
    {
        return ($this->Nom ?? '') . ' ' . ($this->Prenom ?? '');
    }

    // 🔥 Hash automatique du mot de passe
    public function setPasswordAttribute($value)
    {
        // Si le mot de passe n'est pas déjà hashé, le hasher
        if (strlen($value) < 60) {
            $this->attributes['password'] = Hash::make($value);
        } else {
            $this->attributes['password'] = $value;
        }
    }
}