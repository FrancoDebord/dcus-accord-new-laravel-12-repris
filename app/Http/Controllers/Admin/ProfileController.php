<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

/**
 * Page de gestion du compte personnel (Étape 11) : informations, mot de passe, 2FA. Aucune
 * vérification de permission RBAC ici -- un utilisateur gère toujours son propre compte, quel
 * que soit son rôle ; c'est exactement le principe déjà appliqué par les routes Fortify
 * elles-mêmes (user/profile-information, user/password, user/two-factor-*).
 */
class ProfileController extends Controller
{
    public function show()
    {
        $user = Auth::user();

        $twoFactorEnabled = ! is_null($user->two_factor_secret);
        $twoFactorConfirmed = ! is_null($user->two_factor_confirmed_at);

        return view('admin.profile.show', compact('user', 'twoFactorEnabled', 'twoFactorConfirmed'));
    }
}
