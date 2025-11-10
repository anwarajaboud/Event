<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil Utilisateur - Event03</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('CSS/user-home.css') }}">
    <style>
        .hover-card {
            transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
        }
        .hover-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important;
        }
        .card {
            border-radius: 15px;
            border: none;
            background: #fff;
        }
        .badge {
            padding: 0.5em 1em;
        }
        .event-card {
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }
        .event-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
        }
        .event-card-image {
            height: 200px;
                background-image: url("{{ asset('assets/images/events-1.png') }}");
            background-size: cover;
            background-position: center;
            position: relative;
            border-top-left-radius: 15px;
            border-top-right-radius: 15px;
        }
        .event-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.2);
        }
        .event-date {
            position: absolute;
            top: 15px;
            right: 15px;
            background: white;
            border-radius: 10px;
            padding: 10px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
        }
        .event-date .day {
            display: block;
            font-size: 1.5em;
            font-weight: bold;
            color: #333;
            line-height: 1;
        }
        .event-date .month {
            display: block;
            font-size: 0.8em;
            color: #666;
            text-transform: uppercase;
        }
        .event-details {
            display: flex;
            gap: 15px;
        }
        .detail-item {
            color: #666;
            font-size: 0.9em;
        }
        .detail-item i {
            margin-right: 5px;
            color: #3498db;
        }
        .event-actions {
            border-top: 1px solid #eee;
            padding-top: 15px;
            margin-top: auto;
        }
        .btn-group {
            display: flex;
            gap: 10px;
        }
    </style>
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
            <h2 class="section-title">Événements Récents</h2>
            <div class="row g-4">
                @forelse($recentEvents as $event)
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm hover-card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="card-title text-primary mb-0">{{ $event->Nom }}</h5>
                                <span class="badge bg-primary rounded-pill">
                                    <i class="fas fa-calendar"></i> 
                                    {{ $event->date_heure->format('d/m/Y') }}
                                </span>
                            </div>
                            <p class="card-text text-muted mb-3">
                                {{ Str::limit($event->Description, 100) }}
                            </p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-muted small">
                                    <i class="far fa-clock"></i> 
                                    {{ $event->date_heure->format('H:i') }}
                                </span>
                                @if($event->id_user === Auth::id())
                                    <a href="{{ route('events.edit', $event->id_event) }}" class="btn btn-sm btn-outline-primary">
                                        Gérer l'événement
                                    </a>
                                @else
                                    @if($event->isUserParticipating(Auth::id()))
                                        <form action="{{ route('events.cancel-participation', $event->id_event) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-secondary">Ne plus participer</button>
                                        </form>
                                    @else
                                        <form action="{{ route('events.participate', $event->id_event) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline-success">Participer</button>
                                        </form>
                                    @endif
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12">
                    <div class="alert alert-info text-center">
                        Aucun événement récent
                    </div>
                </div>
                @endforelse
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
            <h2 class="section-title mb-4">Tous les Événements</h2>
            <div class="row g-4">
                @forelse($allEvents as $event)
                <div class="col-md-4 col-lg-4 mb-4">
                    <div class="card event-card h-100">
                        <div class="event-card-image">
                            <div class="event-overlay"></div>
                            <div class="event-date">
                                <span class="day">{{ $event->date_heure->format('d') }}</span>
                                <span class="month">{{ $event->date_heure->format('M') }}</span>
                            </div>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title mb-3">{{ $event->Nom }}</h5>
                            <p class="card-text text-muted mb-3">{{ Str::limit($event->Description, 100) }}</p>
                            <div class="event-details mb-3">
                                <div class="detail-item">
                                    <i class="far fa-clock"></i>
                                    {{ $event->date_heure->format('H:i') }}
                                </div>
                                <div class="detail-item">
                                    <i class="fas fa-users"></i>
                                    {{ $event->participants()->count() }} participants
                                </div>
                            </div>
                            <div class="event-actions d-flex justify-content-between align-items-center">
                                @if($event->id_user === Auth::id())
                                    <div class="btn-group">
                                        <a href="{{ route('events.edit', $event->id_event) }}" class="btn btn-outline-primary btn-sm">
                                            <i class="fas fa-edit"></i> Modifier
                                        </a>
                                        <form action="{{ route('events.destroy', $event->id_event) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm ms-2" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet événement?')">
                                                <i class="fas fa-trash"></i> Supprimer
                                            </button>
                                        </form>
                                    </div>
                                    <span class="badge bg-primary">Créateur</span>
                                @else
                                    @if($event->isUserParticipating(Auth::id()))
                                        <form action="{{ route('events.cancel-participation', $event->id_event) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-secondary btn-sm">
                                                <i class="fas fa-times"></i> Ne plus participer
                                            </button>
                                        </form>
                                    @else
                                        <form action="{{ route('events.participate', $event->id_event) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-outline-success btn-sm">
                                                <i class="fas fa-check"></i> Participer
                                            </button>
                                        </form>
                                    @endif
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12">
                    <div class="alert alert-info text-center">
                        <i class="fas fa-info-circle me-2"></i>
                        Aucun événement disponible
                    </div>
                </div>
                @endforelse
            </div>
        </section>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
