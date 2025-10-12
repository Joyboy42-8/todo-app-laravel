<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LogoutController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        // Déconnecte l'utilisateur
        Auth::logout();

        // Invalide la session
        $request->session()->invalidate();

        // Régénère le token CSRF
        $request->session()->regenerateToken();

        // Redirige vers la page de login avec message flash
        return redirect()->route('welcome')->with('success', 'Vous êtes déconnecté avec succès !');
    }
}
