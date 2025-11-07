<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier l'événement - Event03</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('CSS/user-home.css') }}">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('dashboard') }}">
                <img src="https://hebbkx1anhila5yf.public.blob.vercel-storage.com/logo-EBU9CrC4g9ComK5pFaGdrt9uBI8Q8T.jpg"
                    alt="Logo" class="logo">
                Event03
            </a>
        </div>
    </nav>

    <div class="container mt-5">
        <section class="mb-5">
            <h2 class="section-title">Modifier l'Événement</h2>
            <div class="form-card">
                <form action="{{ route('events.update', $event->id_event) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="eventName" class="form-label">Nom de l'événement</label>
                            <input type="text" class="form-control" name="eventName" id="eventName" 
                                value="{{ $event->Nom }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="eventDate" class="form-label">Date et Heure</label>
                            <input type="datetime-local" class="form-control" name="eventDate" id="eventDate" 
                                value="{{ $event->date_heure->format('Y-m-d\TH:i') }}" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="eventDescription" class="form-label">Description</label>
                        <textarea class="form-control" name="eventDescription" id="eventDescription" 
                            rows="3" required>{{ $event->Description }}</textarea>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Mettre à jour</button>
                        <a href="{{ route('dashboard') }}" class="btn btn-secondary">Annuler</a>
                    </div>
                </form>
            </div>
        </section>
        <section>
            <h3 class="section-title">Participants</h3>
            <div class="card p-3">
                @if($event->participants && $event->participants->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Nom</th>
                                    <th>Email</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($event->participants as $participant)
                                    @php $user = $participant->user; @endphp
                                    <tr>
                                        <td>{{ $user ? $user->name : 'Utilisateur supprimé' }}</td>
                                        <td>{{ $user ? $user->email : '-' }}</td>
                                        <td>
                                            @php
                                                $userEmail = $user->email ?? null;
                                            @endphp
                                            @if($userEmail)
                                                <button type="button" class="btn btn-sm btn-primary" onclick="toggleContactForm({{ $participant->id_Participant }})">Contacter</button>

                                                <div id="contact-form-{{ $participant->id_Participant }}" style="display:none; margin-top:8px;">
                                                    <form method="POST" action="{{ route('events.contact-participant', $event->id_event) }}">
                                                        @csrf
                                                        <input type="hidden" name="participant_id" value="{{ $participant->id_Participant }}">
                                                        <div class="mb-2">
                                                            <textarea name="message" class="form-control form-control-sm" rows="3" placeholder="Votre message au participant..."></textarea>
                                                        </div>
                                                        <div class="d-flex gap-2">
                                                            <button type="submit" class="btn btn-sm btn-success">Envoyer</button>
                                                            <button type="button" class="btn btn-sm btn-secondary" onclick="toggleContactForm({{ $participant->id_Participant }})">Annuler</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            @else
                                                -
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p>Aucun participant pour cet événement.</p>
                @endif
            </div>
        </section>
    </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleContactForm(id) {
            const el = document.getElementById('contact-form-' + id);
            if (!el) return;
            el.style.display = (el.style.display === 'none' || el.style.display === '') ? 'block' : 'none';
        }
    </script>
</body>
</html>
