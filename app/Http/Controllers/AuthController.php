<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('login');
    }

    public function register(Request $request)
    {
        try {
            $validated = $request->validate([
                'nom' => 'required|string|max:255',
                'prenom' => 'required|string|max:255',
                'email' => 'required|email|unique:utilisateur,Email',
                'password' => 'required|confirmed|min:6',
            ]);

            $user = User::create([
                'Nom' => $validated['nom'],
                'Prenom' => $validated['prenom'],
                'Email' => $validated['email'],
                'password' => $validated['password'],
                'role' => 'user',
            ]);

            if (!$user) {
                return back()->with('error', 'Erreur lors de la création du compte.');
            }

            Auth::login($user);
            return redirect()->route('dashboard')->with('success', 'Compte créé avec succès!');
        } catch (\Exception $e) {
            return back()->with('error', 'Erreur lors de la création du compte: ' . $e->getMessage())->withInput();
        }
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('Email', $request->email)->first();
        
        if (!$user) {
            return back()->with('error', 'Email ou mot de passe incorrect.');
        }

        if (strlen($user->password) < 60) {
            $user->password = $user->password;
            $user->save();
        }

        $credentials = [
            'Email' => $request->email,
            'password' => $request->password,
        ];

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            
            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }
            
            return redirect()->route('dashboard');
        }

        return back()->with('error', 'Email ou mot de passe incorrect.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }

    public function dashboard()
    {
        return view('dashboard');
    }
}