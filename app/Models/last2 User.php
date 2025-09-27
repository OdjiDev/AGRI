<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles; // C'est le trait essentiel


class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles; // On ajoute HasRoles ici

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    //protected $primaryKey = 'user_id'; // Spécifie la clé primaire personnalisée


    
    protected $fillable = [
        'nom','prenom', 'email', 'telephone', 'password', 'role', 'date_inscription', 'statut', 'email_verified_at'
    ];

    protected $hidden = [
        'password',
    ];
    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
   
    // /**
    //  * The attributes that should be cast.
    //  *
    //  * @var array<string, string>
    //  */
    // protected $casts = [
    //     'email_verified_at' => 'datetime',
    //     'mot_de_passe_hash' => 'hashed', // Assurez-vous que le mot de passe est haché
    //      'created_at' => 'datetime',
    //     'updated_at' => 'datetime',
    // ];
    /**
     * Get the agriculteur associated with the user.
     */   
}