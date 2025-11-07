<?php

namespace App\Http\Controllers;

use App\Models\Evenement;
use App\Models\User;
use App\Models\Participant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EventController extends Controller
{
    public function index()
    {
        $recentEvents = Evenement::latest('date_heure')->take(3)->get();
        $allEvents = Evenement::orderBy('date_heure')->get();
        
        // If the authenticated user is admin, also provide admin data to the dashboard
        if (auth()->check() && auth()->user()->role === 'admin') {
            $users = User::all();
            $adminEvents = Evenement::with('createur')->withCount('participants')->orderBy('date_heure')->get();
            return view('dashboard', compact('recentEvents', 'allEvents', 'users', 'adminEvents'));
        }

        return view('dashboard', compact('recentEvents', 'allEvents'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'eventName' => 'required|string|max:255',
            'eventDescription' => 'required|string',
            'eventDate' => 'required|date',
        ]);

        $event = Evenement::create([
            'Nom' => $validated['eventName'],
            'Description' => $validated['eventDescription'],
            'date_heure' => $validated['eventDate'],
            'id_user' => Auth::id(),
        ]);

        return redirect()->route('dashboard')->with('success', 'Événement créé avec succès!');
    }

    public function destroy($id)
    {
        $event = Evenement::findOrFail($id);
        // Allow deletion if the authenticated user is the creator or an admin
        if ($event->id_user !== Auth::id() && !(Auth::check() && Auth::user()->role === 'admin')) {
            return redirect()->route('dashboard')
                ->with('error', 'Vous n\'êtes pas autorisé à supprimer cet événement.');
        }

        $event->delete();
        return redirect()->route('dashboard')
            ->with('success', 'Événement supprimé avec succès!');
    }

    public function edit($id)
    {
        $event = Evenement::findOrFail($id);
        // Allow edit if creator or admin
        if ($event->id_user !== Auth::id() && !(Auth::check() && Auth::user()->role === 'admin')) {
            return redirect()->route('dashboard')
                ->with('error', 'Vous n\'êtes pas autorisé à modifier cet événement.');
        }

        return view('edit-event', compact('event'));
    }

    public function update(Request $request, $id)
    {
        $event = Evenement::findOrFail($id);
        // Allow update if creator or admin
        if ($event->id_user !== Auth::id() && !(Auth::check() && Auth::user()->role === 'admin')) {
            return redirect()->route('dashboard')
                ->with('error', 'Vous n\'êtes pas autorisé à modifier cet événement.');
        }

        $validated = $request->validate([
            'eventName' => 'required|string|max:255',
            'eventDescription' => 'required|string',
            'eventDate' => 'required|date',
        ]);

        $event->update([
            'Nom' => $validated['eventName'],
            'Description' => $validated['eventDescription'],
            'date_heure' => $validated['eventDate'],
        ]);

        return redirect()->route('dashboard')
            ->with('success', 'Événement mis à jour avec succès!');
    }

    public function participate($id)
    {
        $event = Evenement::findOrFail($id);
        
        // Check if user is not already participating
        if (!$event->isUserParticipating(Auth::id())) {
            Participant::create([
                'id_user' => Auth::id(),
                'id_event' => $id
            ]);
            return redirect()->route('dashboard')
                ->with('success', 'Vous participez maintenant à cet événement!');
        }
        
        return redirect()->route('dashboard')
            ->with('info', 'Vous participez déjà à cet événement.');
    }

    public function cancelParticipation($id)
    {
        $event = Evenement::findOrFail($id);
        
        Participant::where('id_event', $id)
            ->where('id_user', Auth::id())
            ->delete();
            
        return redirect()->route('dashboard')
            ->with('success', 'Vous ne participez plus à cet événement.');
    }
}