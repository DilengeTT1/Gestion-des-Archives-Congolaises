<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

   
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        // Récupère l'utilisateur qui vient de se connecter
        $user = $request->user();

        // 1. Redirection si l'utilisateur est un ORDONNATEUR
        if ($user->hasRole('archiviste')) {
            return redirect()->route('archiviste.dashboard');
        }

        // 2. Redirection si l'utilisateur est un CAISSIER (LA PARTIE AJOUTÉE)
        if ($user->hasRole('administrateur')) {
            return redirect()->route('administrateur.dashboard');
        }

        // 3. Redirection par défaut pour tous les autres (les ASSUJETTIS)
        return redirect()->intended(route('dashboard', absolute: false));
    }

   
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}