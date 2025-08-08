<?php

namespace App\Http\Controllers;

use App\Events\traitementValide;
use App\Models\gestionArchive;
use Illuminate\Http\Request;

class ComptableController extends Controller
{
    /**
     * Affiche le tableau de bord avec les documents en attente de traitement.
     */
    public function dashboard()
    {
        // On récupère toutes les documents qui ont été validées par l'archiviste
        $demandesAPayer = GestionArchive::where('document', 'en_attente_traitement')->latest()->get();
        
        // On envoie ces demandes à la vue du tableau de bord
        return view('comptable.dashboard', [
            'document' => $documentsATraiter
        ]);
    }

    /**
     * Met à jour le statut d'une demande à "payee" et déclenche l'événement.
     */
    public function confirmerTraitement(gestionArchive $document)
    {
        // 1. On met à jour le statut dans la base de données
        $demande->update(['statut' => 'traite']);
        
        // 2. On déclenche l'événement "PaiementValide".
        //    Le Développeur 5 créera un "écouteur" qui réagira à cet événement.
        event(new traitementValide($document));
        
        // 3. On redirige le caissier vers son tableau de bord avec un message de succès
        return redirect()->route('comptable.dashboard')->with('success', 'Le paiement a été confirmé avec succès. ');
    }
}