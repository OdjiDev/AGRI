<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'nom','prenom', 'email', 'telephone', 'password', 'role', 'date_inscription', 'statut', 'email_verified_at'
    ];

    protected $hidden = [
        'password',
    ];

    // public function profil()
    // {
    //     return $this->hasOne(Profil::class);
    // }

    // public function produits()
    // {
    //     return $this->hasMany(produit::class, 'produit_id');
    // }

    // public function orders()
    // {
    //     return $this->hasMany(Commande::class, 'acheteur_id');
    // }


}
