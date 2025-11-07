<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Event03</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('CSS/admin-dashboard.css') }}">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">
                <img src="https://hebbkx1anhila5yf.public.blob.vercel-storage.com/logo-EBU9CrC4g9ComK5pFaGdrt9uBI8Q8T.jpg"
                    alt="Logo" class="logo">
                Event03 - Admin
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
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
        
        <div class="row justify-content-center">
            <div class="col-md-8">
                <h2 class="page-title">Dashboard Administrateur</h2>
                <div class="dashboard-buttons">
                    <a href="{{ route('admin.events') }}" class="btn btn-dashboard">
                        <div class="btn-icon">📅</div>
                        <div class="btn-text">Gérer les Événements</div>
                    </a>
                    <a href="{{ route('admin.users') }}" class="btn btn-dashboard">
                        <div class="btn-icon">👥</div>
                        <div class="btn-text">Gérer les Utilisateurs</div>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>