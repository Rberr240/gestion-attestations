<?php

namespace App\Http\Controllers;

use App\Models\Stagiaire;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class StagiaireController extends Controller
{
    // Liste de tous les stagiaires
    public function index()
    {
        $stagiaires = Stagiaire::all();
        return response()->json($stagiaires);
    }

    // Ajouter un stagiaire
    public function store(Request $request)
    {
        $request->validate([
            'prenom' => 'required|string|max:255',
            'nom' => 'required|string|max:255',
            'email' => 'required|email|unique:stagiaires,email',
            'password' => 'required|string|min:6',
            'filiere' => 'nullable|string|max:255',
        ]);

        $stagiaire = Stagiaire::create([
            'prenom' => $request->prenom,
            'nom' => $request->nom,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'filiere' => $request->filiere,
        ]);

        return response()->json($stagiaire, 201);
    }

    // Afficher un stagiaire
    public function show($id)
    {
        $stagiaire = Stagiaire::findOrFail($id);
        return response()->json($stagiaire);
    }

    // Mettre à jour un stagiaire
    public function update(Request $request, $id)
    {
        $stagiaire = Stagiaire::findOrFail($id);

        $request->validate([
            'prenom' => 'sometimes|required|string|max:255',
            'nom' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|email|unique:stagiaires,email,' . $id,
            'password' => 'nullable|string|min:6',
            'filiere' => 'nullable|string|max:255',
        ]);

        $stagiaire->update([
            'prenom' => $request->prenom ?? $stagiaire->prenom,
            'nom' => $request->nom ?? $stagiaire->nom,
            'email' => $request->email ?? $stagiaire->email,
            'password' => $request->password ? Hash::make($request->password) : $stagiaire->password,
            'filiere' => $request->filiere ?? $stagiaire->filiere,
        ]);

        return response()->json($stagiaire);
    }

    // Supprimer un stagiaire
    public function destroy($id)
    {
        $stagiaire = Stagiaire::findOrFail($id);
        $stagiaire->delete();

        return response()->json(['message' => 'Stagiaire supprimé avec succès']);
    }
}
