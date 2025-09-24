<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Enseignant;
use Illuminate\Support\Facades\Auth;

class EnseignantController extends Controller
{
    // Retourne la liste des enseignants selon le rôle
    public function index()
    {
        $user = Auth::user();

        // Admin voit tous les enseignants
        if ($user->role === 'admin') {
            $enseignants = Enseignant::all();
            return response()->json($enseignants);
        }

        // Enseignant ne voit que sa propre fiche
        if ($user->role === 'enseignant') {
            $enseignant = Enseignant::where('user_id', $user->id)->first();
            if ($enseignant) {
                return response()->json([$enseignant]); // tableau pour la cohérence
            }
        }

        return response()->json(['message' => 'Accès refusé'], 403);
    }

    // Affiche un enseignant spécifique
    public function show($id)
    {
        $user = Auth::user();
        $enseignant = Enseignant::findOrFail($id);

        // Admin peut voir tout
        if ($user->role === 'admin') {
            return response()->json($enseignant);
        }

        // Enseignant ne peut voir que sa propre fiche
        if ($user->role === 'enseignant' && $enseignant->user_id === $user->id) {
            return response()->json($enseignant);
        }

        return response()->json(['message' => 'Accès refusé'], 403);
    }

    // Recherche d'enseignants
    public function search($q)
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            $results = Enseignant::where('nom', 'LIKE', "%$q%")
                ->orWhere('prenom', 'LIKE', "%$q%")
                ->orWhere('email', 'LIKE', "%$q%")
                ->orWhere('cin', 'LIKE', "%$q%")
                ->orWhere('doti', 'LIKE', "%$q%")
                ->get();

            return response()->json($results);
        }

        if ($user->role === 'enseignant') {
            $enseignant = Enseignant::where('user_id', $user->id)
                ->where(function($query) use ($q) {
                    $query->where('nom', 'LIKE', "%$q%")
                          ->orWhere('prenom', 'LIKE', "%$q%")
                          ->orWhere('email', 'LIKE', "%$q%")
                          ->orWhere('cin', 'LIKE', "%$q%")
                          ->orWhere('doti', 'LIKE', "%$q%");
                })
                ->get();

            return response()->json($enseignant);
        }

        return response()->json(['message' => 'Accès refusé'], 403);
    }

    // Récupérer les informations de l’enseignant connecté
    public function me()
    {
        $user = Auth::user();

        if ($user->role === 'enseignant') {
            $enseignant = Enseignant::where('user_id', $user->id)->first();

            if ($enseignant) {
                return response()->json($enseignant);
            }
        }

        return response()->json(['message' => 'Accès refusé'], 403);
    }
}
