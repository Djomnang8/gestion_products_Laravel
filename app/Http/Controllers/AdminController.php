<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    // Liste des vendeurs pour l'admin
    public function index()
    {
        // On récupère uniquement les utilisateurs qui ont le rôle 'vendeur'
        $vendeurs = User::role('vendeur')->get();
        return view('admin.users.index', compact('vendeurs'));
    }

    // Activer ou désactiver un vendeur
    public function toggleStatus(User $user)
    {
        $user->is_active = !$user->is_active;
        $user->save();

        return back()->with('success', 'Le statut du vendeur a été mis à jour.');
    }
}
