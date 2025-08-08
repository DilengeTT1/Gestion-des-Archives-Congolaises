<?php

namespace App\Http\Controllers;

use App\Events\traitementValide;
use App\Models\GesttionArchive;
use Illuminate\Http\Request;

class AdministrateurController extends Controller
{
    /**
     * Affiche le tableau de bord avec les demandes en attente de paiement.
     */
    public function dashboard()
    {
        // On récupère toutes les demandes qui ont été validées par l'ordonnateur
        $demandesAPayer = GestionArchive::where('statut', 'en_attente_traitement')->latest()->get();
        
        // On envoie ces demandes à la vue du tableau de bord
        return view('Administrateur.dashboard', [
            'document' => $documentsAtraiter
        ]);
    }

    /**
     * Met à jour le statut d'une demande à "payee" et déclenche l'événement.
     */
    public function confirmerArchive(GestionArchives $document)
    {
        // 1. On met à jour le statut dans la base de données
        $document->update(['statut' => 'traitee']);
        
        // 2. On déclenche l'événement "ArchivageValide".
        //    Le Développeur 5 créera un "écouteur" qui réagira à cet événement.
        event(new ArchivageValide($document));
        
        // 3. On redirige le caissier vers son tableau de bord avec un message de succès
        return redirect()->route('administrateur.dashboard')->with('success', 'Larchivage a été confirmé avec succès. La génération de la plaque est lancée.');
    }
}