<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EtudiantController;
use App\Http\Controllers\EnseignantController;
use App\Http\Controllers\StagiaireController;
use App\Http\Controllers\AttestationController;

// ====================== ROUTES PUBLIQUES ======================

// Authentification
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

// Liste générale des attestations (public)
Route::get('/attestations', [AttestationController::class, 'index']);

// Supprimer une attestation (public pour test, sinon protéger)
Route::delete('/attestations/{attestation}', [AttestationController::class, 'destroy']);

// ====================== ROUTES PROTÉGÉES (AUTH) ======================
Route::middleware('auth:sanctum')->group(function () {

    // Utilisateur connecté
    Route::get('/user', [AuthController::class, 'profile']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // ====================== ROUTES ENSEIGNANTS ======================
    Route::get('/enseignants', [EnseignantController::class, 'index']);
    Route::get('/enseignants/{id}', [EnseignantController::class, 'show']);
    Route::get('/enseignants/search/{q}', [EnseignantController::class, 'search']);
    Route::get('/enseignants/{id}/attestation', [AttestationController::class, 'enseignant']);

    // Route spéciale pour l’enseignant connecté
    Route::get('/mon-enseignant', [EnseignantController::class, 'me']);
    Route::get('/mon-enseignant/attestation', [AttestationController::class, 'enseignantConnecte']);

    // ====================== ROUTES ÉTUDIANTS ======================
    Route::get('/etudiants', [EtudiantController::class, 'index']);
    Route::get('/etudiants/{id}', [EtudiantController::class, 'show']);
    Route::get('/etudiants/{id}/attestation', [AttestationController::class, 'etudiant']);

    // Route spéciale pour l'étudiant connecté
    Route::get('/mon-etudiant', [EtudiantController::class, 'me']);
    Route::get('/mon-etudiant/attestation', [AttestationController::class, 'etudiantConnecte']);

    // ====================== ROUTES STAGIAIRES ======================
    Route::get('/stagiaires', [StagiaireController::class, 'index']);
    Route::get('/stagiaires/{id}', [StagiaireController::class, 'show']);
    Route::get('/stagiaires/{id}/attestation', [AttestationController::class, 'stagiaire']);
});
