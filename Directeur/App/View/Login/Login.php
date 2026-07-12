<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="/Css/Login.css">
        <title>Direction — Résidence Avotra</title>
    </head>
    <body>
        <main class="login-page">

            <div class="orb orb-1"></div>
            <div class="orb orb-2"></div>
            <div class="orb orb-3"></div>
            <div class="accent-line-left"></div>
            <div class="accent-line-right"></div>

            <div class="login-card">

                <div class="login-logo">
                    <img src="/img/LogodeResidenceAvotra.png" alt="Résidence Avotra" class="logo-img">
                    <span class="logo-title">Residence</span>
                </div>

                <h2 class="login-welcome">Accès Direction</h2>

                <?php if (isset($erreur) && $erreur): ?>
                    <div class="erreur"><?= htmlspecialchars($erreur) ?></div>
                <?php endif; ?>

                <form method="POST" action="/login/authenticate" class="login-form">
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" name="email" id="email"
                            placeholder="votre@email.com" required>
                    </div>
                    <div class="form-group">
                        <label for="password">Mot de passe</label>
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
                    <button type="submit" class="btn-primary">Se connecter</button>
                </form>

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