<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AttestationController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/attestation/etudiant/{id}', [AttestationController::class, 'etudiant'])->name('attestation.etudiant');
Route::get('/attestation/enseignant/{id}', [AttestationController::class, 'enseignant'])->name('attestation.enseignant');
