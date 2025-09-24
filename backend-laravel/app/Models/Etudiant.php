<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Etudiant extends Model
{
    use HasFactory;

protected $fillable = [
    'user_id',
    'nom',
    'prenom',
    'cne',
    'cin',
    'date_naissance',
    'filiere',
    'niveau', // <-- corrigé
    'email',
    'image',
    'releve',
];



    // Dans App\Models\Etudiant.php
public function user()
{
    return $this->belongsTo(User::class);
}


}

