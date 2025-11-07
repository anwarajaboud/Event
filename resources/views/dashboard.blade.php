<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil Utilisateur - Event03</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('CSS/user-home.css') }}">
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">
                <img src="https://hebbkx1anhila5yf.public.blob.vercel-storage.com/logo-EBU9CrC4g9ComK5pFaGdrt9uBI8Q8T.jpg"
                    alt="Logo" class="logo">
                Event03
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <span class="nav-link">Bienvenue, <strong>{{ auth()->user()->Prenom ?? 'Utilisateur' }} {{ auth()->user()->Nom ?? '' }}</strong></span>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn-logout" href="{{ route('logout') }}">Déconnexion</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif
        @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif
        @if(session('info'))
        <div class="alert alert-info alert-dismissible fade show" role="alert">
            {{ session('info') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif
        
        <section class="mb-5">
            <h2 class="section-title">3 Derniers Événements</h2>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Description</th>
                            <th>Date et Heure</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentEvents as $event)
                        <tr>
                            <td>{{ $event->Nom }}</td>
                            <td>{{ $event->Description }}</td>
                            <td>{{ $event->date_heure->format('d/m/Y H:i') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="text-center">Aucun événement récent</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        @if(auth()->check() && auth()->user()->role === 'admin')
        <section class="mb-5">
            <h2 class="section-title">Administration</h2>

            <div class="row">
                <div class="col-md-6">
                    <div class="card mb-4">
                        <div class="card-header">Utilisateurs</div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Nom</th>
                                            <th>Prénom</th>
                                            <th>Email</th>
                                            <th>Rôle</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($users ?? [] as $user)
                                            <tr>
                                                <td>{{ $user->id_user }}</td>
                                                <td>{{ $user->Nom }}</td>
                                                <td>{{ $user->Prenom }}</td>
                                                <td>{{ $user->Email }}</td>
                                                <td>{{ $user->role }}</td>
                                                <td>
                                                    <a href="{{ route('admin.users.edit', $user->id_user) }}" class="btn btn-sm btn-primary">Modifier</a>
                                                    @if(Auth::id() !== $user->id_user)
                                                    <form action="{{ route('admin.users.destroy', $user->id_user) }}" method="POST" style="display:inline-block;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Supprimer cet utilisateur?')">Supprimer</button>
                                                    </form>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card mb-4">
                        <div class="card-header">Événements (Admin)</div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Nom</th>
                                            <th>Date</th>
                                            <th>Créateur</th>
                                            <th>Participants</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($adminEvents ?? [] as $event)
                                            <tr>
                                                <td>{{ $event->id_event }}</td>
                                                <td>{{ $event->Nom }}</td>
                                                <td>{{ $event->date_heure->format('d/m/Y H:i') }}</td>
                                                <td>{{ $event->createur ? $event->createur->Nom . ' ' . $event->createur->Prenom : 'N/A' }}</td>
                                                <td>{{ $event->participants_count ?? $event->participants()->count() }}</td>
                                                <td>
                                                    <a href="{{ route('events.edit', $event->id_event) }}" class="btn btn-sm btn-warning">Modifier</a>
                                                    <form action="{{ route('events.destroy', $event->id_event) }}" method="POST" style="display:inline-block;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Supprimer cet événement?')">Supprimer</button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        @endif

        <section class="mb-5">
            <h2 class="section-title">Créer un Événement</h2>
            <div class="form-card">
                <form action="{{ route('events.store') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="eventName" class="form-label">Nom de l'événement</label>
                            <input type="text" class="form-control" name="eventName" id="eventName" placeholder="Entrez le nom" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="eventDate" class="form-label">Date et Heure</label>
                            <input type="datetime-local" class="form-control" name="eventDate" id="eventDate" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="eventDescription" class="form-label">Description</label>
                        <textarea class="form-control" name="eventDescription" id="eventDescription" rows="3"
                            placeholder="Décrivez votre événement" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Créer l'événement</button>
                </form>
            </div>
        </section>


        <section class="mb-5">
            <h2 class="section-title">Tous les Événements</h2>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Description</th>
                            <th>Date et Heure</th>
                            <th>Actions</th>
                            <th></th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($allEvents as $event)
                        <tr>
                            <td>{{ $event->Nom }}</td>
                            <td>{{ $event->Description }}</td>
                            <td>{{ $event->date_heure->format('d/m/Y H:i') }}</td>
                            <td>
                                @if($event->id_user !== Auth::id())
                                    @if($event->isUserParticipating(Auth::id()))
                                        <form action="{{ route('events.cancel-participation', $event->id_event) }}" method="POST" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-secondary">Ne plus participer</button>
                                        </form>
                                    @else
                                        <form action="{{ route('events.participate', $event->id_event) }}" method="POST" style="display: inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-info">Participer</button>
                                        </form>
                                    @endif
                                @else
                                    <span class="badge bg-primary">Créateur</span>
                                @endif
                            </td>
                            @if($event->id_user === Auth::id())
                            <td>
                                <a href="{{ route('events.edit', $event->id_event) }}" class="btn btn-sm btn-warning">Modifier</a>
                            </td>
                            <td>
                                <form action="{{ route('events.destroy', $event->id_event) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet événement?')">Supprimer</button>
                                </form>
                            </td>
                            @else
                            <td colspan="2"></td>
                            @endif
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center">Aucun événement disponible</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
