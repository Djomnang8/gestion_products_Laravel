<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Login;
use App\Services\JournalService; // <-- LIGNE MANQUANTE AJOUTÉE ICI
use App\Services\ReportService;  // <-- LIGNE MANQUANTE AJOUTÉE ICI

class LogSuccessfulLogin
{
    public function handle(Login $event)
    {
        $user = $event->user;

        // 1. Enregistrement en Base de données (Journal immuable)
        JournalService::log("Authentification client", null, ['email' => $user->email]);

        // 2. Génération/Mise à jour du fichier .txt avec le tableau des commandes
        // On vérifie d'abord si l'utilisateur a le rôle 'client'
        if ($user->hasRole('client')) {
            ReportService::updateClientReport($user);
        }
    }
}
