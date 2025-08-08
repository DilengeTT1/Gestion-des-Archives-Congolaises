<?php

namespace App\Http\Controllers;

use App\Models\gestionArchive;
use Illuminate\Http\Request;

class ArchivisteController extends Controller
{
    /**
     * Affiche le tableau de bord de l'archiviste avec les demandes à valider.
     */
    public function dashboard()
    {
        // On récupère toutes les documents qui ont le statut 'en_attente_validation'
        // et on les trie de la plus récente à la plus ancienne.
        $demandesEnAttente = gestionArchive::where('statut', 'en_attente_validation')->latest()->get();
        
        // Pour l'instant, on va juste retourner un simple message pour vérifier que ça marche.
        // On créera la vraie vue juste après.
       return view('archiviste.dashboard',[ 'document' => $demandesEnAttente]);
    }

    /**
     * Valide une demande.
     */
    public function valider(gestionArchive $demande)
    {
        $demande->update(['statut' => 'en_attente_traitement']);
        
        return redirect()->route('document.dashboard')->with('success', 'Le document a été validée.');
    }

    /**
     * Rejette une demande.
     */
    public function rejeter(Request $request, gestionArchive $demande)
    {
        $request->validate(['motif_rejet' => 'required|string|min:10']);
        
        $demande->update([
            'statut' => 'rejetee',
            'motif_rejet' => $request->input('motif_rejet')
        ]);
        
        return redirect()->route('archiviste.dashboard')->with('success', 'Le document a été rejetée.');
    }
}