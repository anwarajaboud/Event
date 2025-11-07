<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\PasswordResetCode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class PasswordResetController extends Controller
{
    // Envoyer le code par email
    public function sendResetCode(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        // Vérifier si l'email existe dans la base
        $user = User::where('Email', $request->email)->first();

        if (!$user) {
            return back()->with('error', 'Cet email n\'existe pas dans notre système.');
        }

        // Générer un code à 6 chiffres
        $code = sprintf("%06d", mt_rand(1, 999999));

        // Supprimer les anciens codes pour cet email
        PasswordResetCode::where('email', $request->email)->delete();

        // Enregistrer le nouveau code (valide 15 minutes)
        PasswordResetCode::create([
            'email' => $request->email,
            'code' => $code,
            'expires_at' => Carbon::now()->addMinutes(15),
        ]);

        // Envoyer l'email
        try {
            Mail::raw(
                "Bonjour " . $user->Nom . " " . $user->Prenom . " !\n\n" .
                "Vous avez demandé la réinitialisation de votre mot de passe.\n\n" .
                "Votre code de confirmation est : " . $code . "\n\n" .
                "Ce code est valide pendant 15 minutes.\n\n" .
                "Si vous n'avez pas demandé cette réinitialisation, ignorez cet email.",
                function ($message) use ($user) {
                    $message->to($user->Email)
                            ->subject('🔐 Code de réinitialisation de mot de passe');
                }
            );

            return redirect()->route('password.verify')
                ->with('email', $request->email)
                ->with('success', 'Un code de vérification a été envoyé à votre email !');

        } catch (\Exception $e) {
            return back()->with('error', 'Erreur d\'envoi d\'email : ' . $e->getMessage());
        }
    }

    // Afficher le formulaire de vérification + nouveau mot de passe
    public function showVerifyForm()
    {
        return view('reset-password');
    }

    // Vérifier le code et changer le mot de passe
    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'code' => 'required|string|size:6',
            'password' => 'required|string|min:6',
            'password_confirmation' => 'required|same:password',
        ]);

        // Vérifier si l'email existe
        $user = User::where('Email', $request->email)->first();

        if (!$user) {
            return back()->withInput()->with('error', 'Email incorrect.');
        }

        // Vérifier le code
        $resetCode = PasswordResetCode::where('email', $request->email)
            ->where('code', $request->code)
            ->where('expires_at', '>', Carbon::now())
            ->first();

        if (!$resetCode) {
            return back()->withInput()->with('error', 'Code invalide ou expiré.');
        }

        // Mettre à jour le mot de passe
        $user->update([
            'password' => Hash::make($request->password)
        ]);

        // Supprimer le code utilisé
        $resetCode->delete();

        // Connecter automatiquement l'utilisateur
        Auth::login($user);

        return redirect()->route('dashboard')
            ->with('success', 'Mot de passe changé avec succès ! Vous êtes maintenant connecté.');
    }
}