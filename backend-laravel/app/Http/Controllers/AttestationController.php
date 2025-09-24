<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Attestation;
use App\Models\Etudiant;
use App\Models\Enseignant;
use App\Models\Stagiaire;
use Barryvdh\DomPDF\Facade\Pdf;

class AttestationController extends Controller
{
    // Retourner toutes les attestations
    public function index()
    {
        return Attestation::all();
    }

    // Générer une attestation PDF pour un étudiant par ID
    public function etudiant($id)
    {
        $etudiant = Etudiant::findOrFail($id);

        $attestation = Attestation::create([
            'user_id' => $etudiant->id,
            'type' => 'Attestation de scolarité',
            'date' => now(),
        ]);

        $pdf = Pdf::loadView('pdf.attestation_etudiant', [
            'etudiant' => $etudiant,
            'attestation' => $attestation
        ]);

        return $pdf->download("attestation_etudiant_{$etudiant->id}.pdf");
    }

    // Générer une attestation PDF pour l'étudiant connecté
    public function etudiantConnecte(Request $request)
    {
        $etudiant = $request->user(); // utilisateur connecté

        $attestation = Attestation::create([
            'user_id' => $etudiant->id,
            'type' => 'Attestation de scolarité',
            'date' => now(),
        ]);

        $pdf = Pdf::loadView('pdf.attestation_etudiant', [
            'etudiant' => $etudiant,
            'attestation' => $attestation
        ]);

        return $pdf->download("attestation_etudiant_{$etudiant->id}.pdf");
    }

    // Générer une attestation PDF pour un enseignant par ID
    public function enseignant($id)
    {
        $enseignant = Enseignant::findOrFail($id);

        $attestation = Attestation::create([
            'user_id' => $enseignant->id,
            'type' => 'Attestation pour enseignant',
            'date' => now(),
        ]);

        $pdf = Pdf::loadView('pdf.attestation_enseignant', [
            'personnel' => $enseignant,
            'attestation' => $attestation
        ]);

        return $pdf->download("attestation_enseignant_{$enseignant->id}.pdf");
    }

    // Générer une attestation PDF pour l'enseignant connecté
    public function enseignantConnecte(Request $request)
    {
        $enseignant = $request->user(); // utilisateur connecté

        $attestation = Attestation::create([
            'user_id' => $enseignant->id,
            'type' => 'Attestation pour enseignant',
            'date' => now(),
        ]);

        $pdf = Pdf::loadView('pdf.attestation_enseignant', [
            'personnel' => $enseignant,
            'attestation' => $attestation
        ]);

        return $pdf->download("attestation_enseignant_{$enseignant->id}.pdf");
    }

    // Générer une attestation PDF pour un stagiaire
    public function stagiaire($id)
    {
        $stagiaire = Stagiaire::findOrFail($id);

        $attestation = Attestation::create([
            'user_id' => $stagiaire->id,
            'type' => 'Attestation de stage',
            'date' => now(),
        ]);

        $pdf = Pdf::loadView('pdf.stagiaire', [
            'stagiaire' => $stagiaire,
            'attestation' => $attestation,
            'responsable' => 'M. Rachid Berrada',
            'etablissement' => 'Faculté HighTech',
            'date' => date('d/m/Y'),
            'date_debut' => '01/07/2025',
            'date_fin' => '31/08/2025',
        ]);

        return $pdf->download("attestation_stagiaire_{$stagiaire->id}.pdf");
    }

    // Supprimer une attestation
    public function destroy($id)
    {
        $attestation = Attestation::find($id);
        if ($attestation) {
            $attestation->delete();
            return response()->json(['message' => 'Attestation supprimée avec succès']);
        }

        return response()->json(['message' => 'Attestation non trouvée'], 404);
    }
}
