<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Etudiant;
use Illuminate\Support\Facades\Auth;

class EtudiantController extends Controller
{
    /**
     * Retourner tous les étudiants visibles par l'utilisateur connecté
     */
    public function index()
    {
        $user = Auth::user();

        // Admin voit tous les étudiants
        if ($user->role === 'admin') {
            return response()->json(Etudiant::all());
        }

        // Étudiant voit uniquement sa propre fiche
        if ($user->role === 'etudiant') {
            $etudiant = Etudiant::where('user_id', $user->id)->first();
            return response()->json($etudiant ? [$etudiant] : []);
        }

        return response()->json(['message' => 'Accès refusé'], 403);
    }

    /**
     * Retourner un étudiant par son ID
     */
    public function show($id)
    {
        $user = Auth::user();
        $etudiant = Etudiant::findOrFail($id);

        // Admin peut voir tout
        if ($user->role === 'admin') {
            return response()->json($etudiant);
        }

        // Étudiant ne peut voir que sa propre fiche
        if ($user->role === 'etudiant' && $etudiant->user_id === $user->id) {
            return response()->json($etudiant);
        }

        return response()->json(['message' => 'Accès refusé'], 403);
    }

    /**
     * Rechercher des étudiants par nom, prénom, CNE ou CIN
     */
    public function search($q)
    {
        $user = Auth::user();

        // Admin peut rechercher tous les étudiants
        if ($user->role === 'admin') {
            $results = Etudiant::where('nom', 'LIKE', "%$q%")
                        ->orWhere('prenom', 'LIKE', "%$q%")
                        ->orWhere('cne', 'LIKE', "%$q%")
                        ->orWhere('cin', 'LIKE', "%$q%")
                        ->get();
            return response()->json($results);
        }

        // Étudiant peut rechercher uniquement sa propre fiche
        if ($user->role === 'etudiant') {
            $results = Etudiant::where('user_id', $user->id)
                        ->where(function($query) use ($q) {
                            $query->where('nom', 'LIKE', "%$q%")
                                  ->orWhere('prenom', 'LIKE', "%$q%")
                                  ->orWhere('cne', 'LIKE', "%$q%")
                                  ->orWhere('cin', 'LIKE', "%$q%");
                        })
                        ->get();
            return response()->json($results);
        }

        return response()->json(['message' => 'Accès refusé'], 403);
    }
    /**
 * Retourner la fiche de l'étudiant connecté
 */
public function me()
{
    $user = Auth::user();
    $etudiant = Etudiant::where('user_id', $user->id)->first();

    if (!$etudiant) {
        return response()->json(['message' => 'Étudiant introuvable'], 404);
    }

    return response()->json($etudiant);
}

}
