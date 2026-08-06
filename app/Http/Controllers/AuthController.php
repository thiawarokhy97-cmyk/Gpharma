<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function verification()
    {
        // Vérifier si l'utilisateur est deja connecté,redirige vers le dashboard
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    } 
    public function login(Request $request){
        // 1 valider les données du formulaire
        $request->validate([
            'email'=>'required|email',
            'password'=>'required|min:6'
        ], [
            'email.required'=>'L\'email est requis',
            'email.email'=>'L\'email doit être une adresse email valide.',
            'password.required'=>'Le mot de passe est obligatoire.',
            'password.min'=>'Le mot de passe doit comporter au moins 6 caractères.',
        ]);
        // 2 Recuperer les indentifiants
        $scredentials = $request->only('email','password');
        $remember = $request->boolean('remember');

        // 3 Tentative de connexion
        if (Auth::attempt($scredentials, $remember)) {
            //  Recuperer la session pour la securiré
            $request->session()->regenerate();
            // Rediriger vers le dashboardS
            return redirect()->intended(route('dashboard'))
            ->with('success', 'Bienvenue '.Auth::user()->name.'!');
        }
        // 4 En cas d'echec de connexion
        return back()
        ->withInput($request->only('email'))
         ->withErrors([
            'email'=> 'ces identifiants ne correspondent pas à aucun compte.',
            ]);
         }
         // 5 Deconnexion
            public function logout(Request $request){   
                Auth::logout();

                // Invalider la session
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                // Rediriger vers la page de connexion
                return redirect()->route('login')
                ->with('success', 'Vous avez été déconnecté avec succès.');
            }

    //
}
