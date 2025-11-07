<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Evenement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function dashboard()
    {
        if (Auth::user()->role !== 'admin') {
            return redirect()->route('dashboard')
                ->with('error', 'Accès non autorisé.');
        }
        return view('admin.dashboard');
    }

    public function users()
    {
        if (Auth::user()->role !== 'admin') {
            return redirect()->route('dashboard')
                ->with('error', 'Accès non autorisé.');
        }
        $users = User::all();
        return view('admin.users', compact('users'));
    }

    public function events()
    {
        if (Auth::user()->role !== 'admin') {
            return redirect()->route('dashboard')
                ->with('error', 'Accès non autorisé.');
        }
        // Eager load creator and participants count to avoid N+1 and to provide participants_count in the view
        $events = Evenement::with('createur')->withCount('participants')->get();
        return view('admin.events', compact('events'));
    }

    public function editUser($id)
    {
        if (Auth::user()->role !== 'admin') {
            return redirect()->route('dashboard')
                ->with('error', 'Accès non autorisé.');
        }
        $user = User::findOrFail($id);
        return view('admin.edit-user', compact('user'));
    }

    public function updateUser(Request $request, $id)
    {
        if (Auth::user()->role !== 'admin') {
            return redirect()->route('dashboard')
                ->with('error', 'Accès non autorisé.');
        }

        $user = User::findOrFail($id);

        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:utilisateur,Email,'.$id.',id_user',
            'role' => 'required|in:user,admin',
            'password' => 'nullable|min:6|confirmed',
        ]);

        $userData = [
            'Nom' => $validated['nom'],
            'Prenom' => $validated['prenom'],
            'Email' => $validated['email'],
            'role' => $validated['role'],
        ];

        if (!empty($validated['password'])) {
            $userData['password'] = Hash::make($validated['password']);
        }

        $user->update($userData);

        return redirect()->route('admin.users')
            ->with('success', 'Utilisateur mis à jour avec succès!');
    }

    public function destroyUser($id)
    {
        if (Auth::user()->role !== 'admin') {
            return redirect()->route('dashboard')
                ->with('error', 'Accès non autorisé.');
        }

        if (Auth::id() === (int)$id) {
            return redirect()->route('admin.users')
                ->with('error', 'Vous ne pouvez pas supprimer votre propre compte.');
        }

        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('admin.users')
            ->with('success', 'Utilisateur supprimé avec succès!');
    }
}