<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable; // Pour authentification
use Illuminate\Notifications\Notifiable;

class Stagiaire extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'stagiaires';

    protected $fillable = [
        'prenom',
        'nom',
        'email',
        'password',
        'filiere',
    ];

    protected $hidden = [
        'password',
    ];
}
