<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/Css/Login.css">
    <title>Connexion — Résidence</title>
</head>
<body>
<main class="login-page">

    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="orb orb-3"></div>

    <div class="login-card">

        <div class="login-logo">
            <span class="logo-title">Residence</span>
        </div>

        <p class="login-welcome-label">WELCOME</p>

        <div class="login-tabs">
            <span class="tab active">SIGN IN</span>
        </div>

        <?php if (isset($error) && $error): ?>
            <div class="erreur"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="/login/authenticate" class="login-form">
            <div class="form-group">
                <label for="email">EMAIL</label>
                <input type="email" name="email" id="email"
                       placeholder="you@example.com" required>
            </div>
            <div class="form-group">
                <label for="password">PASSWORD</label>
                <div class="input-pw-wrap">
                    <input type="password" name="password" id="password"
                           placeholder="••••••••" required>
                    <button type="button" class="toggle-pw"
                            onclick="togglePw('password', this)"
                            aria-label="Afficher le mot de passe">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="1.8">
                            <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                    </button>
                </div>
            </div>
            <button type="submit" class="btn-primary">SIGN IN</button>
        </form>

        <!-- Lien retour vers l'accueil -->
        <div class="login-footer" style="margin-top: 15px; text-align: center;">
            <a href="/" style="color: rgba(255,255,255,0.4); text-decoration: none; font-size: 0.8rem; transition: color 0.3s;">
                <i class="fas fa-arrow-left"></i> Retour à l'accueil
            </a>
        </div>

    </div>
</main>

<script>
    function togglePw(id, btn) {
        const input = document.getElementById(id);
        const isHidden = input.type === 'password';
        input.type = isHidden ? 'text' : 'password';
        btn.style.opacity = isHidden ? '1' : '0.4';
    }
</script>
</body>
</html>