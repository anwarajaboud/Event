<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Changer le Mot de Passe - Event03</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .logo-header {
            width: 80px;
            height: 80px;
            border-radius: 50%;
        }
        .card {
            border-radius: 15px;
        }
        .verification-code {
            font-size: 1.5rem;
            letter-spacing: 0.5rem;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <!-- Header with centered logo -->
    <header class="text-center py-4">
        <img src="https://hebbkx1anhila5yf.public.blob.vercel-storage.com/logo-EBU9CrC4g9ComK5pFaGdrt9uBI8Q8T.jpg"
            alt="Event03 Logo" class="logo-header">
    </header>

    <!-- Main Content -->
    <main class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-lg border-0">
                    <div class="card-header bg-primary text-white text-center py-4">
                        <h2 class="mb-0">Changer Votre Mot de Passe</h2>
                        <p class="small mb-0 mt-2">Sécurisez votre compte avec un nouveau mot de passe</p>
                    </div>
                    <div class="card-body p-5">
                        @if(session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif
                        
                        @if(session('error'))
                            <div class="alert alert-danger">{{ session('error') }}</div>
                        @endif

                        @if($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('password.reset') }}">
                            @csrf
                            
                            <!-- Email Input -->
                            <div class="mb-4">
                                <label for="email" class="form-label fw-bold">Adresse E-mail</label>
                                <input type="email" class="form-control form-control-lg" name="email" id="email"
                                    placeholder="exemple@email.com" value="{{ session('email') ?? old('email') }}" required>
                                <small class="text-muted">L'email où vous avez reçu le code</small>
                            </div>

                            <!-- Verification Code Input -->
                            <div class="mb-4">
                                <label for="code" class="form-label fw-bold">Code de Vérification</label>
                                <input type="text" class="form-control form-control-lg text-center verification-code"
                                    name="code" id="code" placeholder="000000" maxlength="6" pattern="[0-9]{6}"
                                    value="{{ old('code') }}" required>
                                <small class="text-muted">Entrez les 6 chiffres reçus par e-mail</small>
                            </div>

                            <!-- New Password Input -->
                            <div class="mb-4">
                                <label for="password" class="form-label fw-bold">Nouveau Mot de Passe</label>
                                <input type="password" class="form-control form-control-lg" name="password" id="password"
                                    placeholder="••••••••" required>
                                <small class="text-muted">Minimum 6 caractères</small>
                            </div>

                            <!-- Confirm Password Input -->
                            <div class="mb-4">
                                <label for="password_confirmation" class="form-label fw-bold">Confirmer le Mot de Passe</label>
                                <input type="password" class="form-control form-control-lg" name="password_confirmation" 
                                    id="password_confirmation" placeholder="••••••••" required>
                                <small class="text-muted">Doit être identique au mot de passe ci-dessus</small>
                            </div>

                            <!-- Submit Button -->
                            <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold">
                                Changer le Mot de Passe
                            </button>
                        </form>

                        <div class="text-center mt-3">
                            <a href="{{ route('login') }}" class="text-decoration-none">Retour à la connexion</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="text-white text-center py-4 mt-5">
        <p class="mb-0">&copy; 2025 Event03. Tous droits réservés.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>