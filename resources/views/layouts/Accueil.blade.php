<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event03 - Gestion d'Événements</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../../css/style.css">
    <style>
        :root {
            --primary-color: #3498db;
            --secondary-color: #2ecc71;
            --dark-color: #2c3e50;
            --light-color: #ecf0f1;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
        }

        .hero-section {
            background: linear-gradient(rgba(44, 62, 80, 0.7), rgba(52, 152, 219, 0.7)),
                        url('../../assets/premium_photo-1663089174939-5870.png') center/cover;
            color: white;
            padding: 120px 0;
            text-align: center;
            min-height: 600px;
            display: flex;
            align-items: center;
            background-attachment: fixed;
        }

        .feature-card {
            border: none;
            border-radius: 15px;
            transition: transform 0.3s ease;
            height: 100%;
        }

        .feature-card:hover {
            transform: translateY(-10px);
        }

        .feature-icon {
            font-size: 2.5rem;
            color: var(--primary-color);
            margin-bottom: 1rem;
        }

        .stats-section {
            background-color: var(--dark-color);
            color: white;
            padding: 60px 0;
        }

        .stat-item {
            text-align: center;
            padding: 20px;
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            color: var(--secondary-color);
        }

        .cta-section {
            background-color: var(--light-color);
            padding: 80px 0;
        }

        .navbar {
            background-color: var(--dark-color);
        }

        .navbar-brand img {
            height: 40px;
            margin-right: 10px;
        }

        .nav-link {
            color: white !important;
            margin: 0 10px;
        }

        .btn-primary {
            background-color: var(--primary-color);
            border: none;
            padding: 10px 25px;
        }

        .btn-primary:hover {
            background-color: #2980b9;
        }

        footer {
            background-color: var(--dark-color);
            color: white;
            padding: 40px 0;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="#">
                <img src="https://hebbkx1anhila5yf.public.blob.vercel-storage.com/logo-EBU9CrC4g9ComK5pFaGdrt9uBI8Q8T.jpg" alt="Logo">
                Event03
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">

            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <h1 class="display-4 mb-4">Organisez vos événements en toute simplicité</h1>
            <p class="lead mb-5">Une plateforme intuitive pour créer, gérer et participer à des événements exceptionnels</p>
            <a href="{{ route('login') }}" class="btn btn-primary btn-lg">Commencer maintenant</a>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-5">
        <div class="container">
            <h2 class="text-center mb-5">Nos Fonctionnalités</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card feature-card shadow p-4">
                        <div class="text-center">
                            <i class="fas fa-calendar-plus feature-icon"></i>
                            <h3>Création d'Événements</h3>
                            <p>Créez facilement des événements avec tous les détails nécessaires en quelques clics.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card feature-card shadow p-4">
                        <div class="text-center">
                            <i class="fas fa-users feature-icon"></i>
                            <h3>Gestion des Participants</h3>
                            <p>Suivez les inscriptions et communiquez facilement avec vos participants.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card feature-card shadow p-4">
                        <div class="text-center">
                            <i class="fas fa-bell feature-icon"></i>
                            <h3>Notifications</h3>
                            <p>Restez informé avec des notifications par email pour chaque nouvel événement.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container">
            <div class="row">
                <div class="col-md-4 stat-item">
                    <div class="stat-number">100+</div>
                    <div>Événements Organisés</div>
                </div>
                <div class="col-md-4 stat-item">
                    <div class="stat-number">1000+</div>
                    <div>Utilisateurs Actifs</div>
                </div>
                <div class="col-md-4 stat-item">
                    <div class="stat-number">95%</div>
                    <div>Satisfaction Client</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="cta-section text-center">
        <div class="container">
            <h2 class="mb-4">Prêt à organiser votre prochain événement ?</h2>
            <p class="mb-4">Rejoignez notre communauté et commencez à créer des événements mémorables dès aujourd'hui.</p>
            <a href="{{ route('login') }}" class="btn btn-primary btn-lg">Créer un compte gratuitement</a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="text-center">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <p>&copy; 2025 Event03. Tous droits réservés.</p>
                    <div class="mt-3">
                        <a href="#" class="text-white me-3"><i class="fab fa-facebook"></i></a>
                        <a href="#" class="text-white me-3"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-white me-3"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-white"><i class="fab fa-linkedin"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
