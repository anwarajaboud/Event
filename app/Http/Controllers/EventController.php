<?php

namespace App\Http\Controllers;

use App\Models\Evenement;
use App\Models\User;
use App\Models\Participant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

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

        // 🔥 Envoi des emails à tous les utilisateurs
        try {
            // Récupère uniquement les utilisateurs avec un email valide
            $users = User::whereNotNull('Email')
                         ->where('Email', '!=', '')
                         ->get();
            
            $emailsSent = 0;
            
            foreach ($users as $user) {
                try {
                    Mail::raw(
                        "Bonjour " . $user->Nom . " " . $user->Prenom . " !\n\n" .
                        "Un nouvel événement a été créé :\n\n" .
                        "📌 Titre : " . $event->Nom . "\n" .
                        "📝 Description : " . $event->Description . "\n" .
                        "📅 Date : " . $event->date_heure . "\n\n" .
                        "Connectez-vous sur http://127.0.0.1:8000 pour plus de détails et participer !",
                        function ($message) use ($user, $event) {
                            $message->to($user->Email)
                                    ->subject('🎉 Nouvel événement : ' . $event->Nom);
                        }
                    );
                    $emailsSent++;
                } catch (\Exception $mailException) {
                    // Continue même si un email échoue
                    \Log::warning("Échec d'envoi email à {$user->Email}: " . $mailException->getMessage());
                }
            }
            
            if ($emailsSent > 0) {
                return redirect()->route('dashboard')
                    ->with('success', 'Événement créé et ' . $emailsSent . ' utilisateur(s) notifié(s) par email !');
            } else {
                return redirect()->route('dashboard')
                    ->with('warning', 'Événement créé mais aucun email n\'a pu être envoyé.');
            }
            
        } catch (\Exception $e) {
            // Si l'envoi d'email échoue, l'événement est quand même créé
            return redirect()->route('dashboard')
                ->with('warning', 'Événement créé mais erreur d\'envoi email : ' . $e->getMessage());
        }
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

        // Charger les participants et leurs utilisateurs pour la vue
        $event->load('participants.user');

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

    /**
     * Send a message to a participant via server-side email (does not rely on user's mail client).
     * Expects: participant_id, message
     */
    public function contactParticipant(Request $request, $id)
    {
        $validated = $request->validate([
            'participant_id' => 'required|integer|exists:participant,id_Participant',
            'message' => 'required|string|max:2000',
        ]);

        $participant = Participant::find($validated['participant_id']);

        if (!$participant || $participant->id_event != $id) {
            return back()->with('error', 'Participant non trouvé pour cet événement.');
        }

        $user = $participant->user;
        if (!$user || empty($user->email)) {
            return back()->with('error', 'L\'utilisateur n\'a pas d\'adresse e-mail valide.');
        }

        try {
            $subject = "Message à propos de l'événement: {$participant->event->Nom}";

            Mail::raw($validated['message'], function ($message) use ($user, $subject) {
                $message->to($user->email)
                        ->subject($subject);
            });

            return back()->with('success', 'Message envoyé au participant.');
        } catch (\Exception $e) {
            \Log::error('Erreur envoi message participant: '.$e->getMessage());
            return back()->with('error', 'Erreur lors de l\'envoi du message.');
        }
    }
}