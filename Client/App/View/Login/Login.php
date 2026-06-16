<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="/Css/Login.css">
        <title>Login — Residence</title>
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

            <h2 class="login-welcome">Welcome</h2>

            <?php if (isset($erreur) && $erreur): ?>
                <div class="erreur"><?= htmlspecialchars($erreur) ?></div>
            <?php endif; ?>

            <div class="login-tabs">
                <button class="tab active" id="tab-signin" onclick="switchTab('signin')">Sign In</button>
                <button class="tab" id="tab-register" onclick="switchTab('register')">Register</button>
            </div>

            <div class="tab-content active" id="panel-signin">
                <form method="POST" action="/login" class="login-form">
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" name="email" id="email" placeholder="you@example.com" required>
                    </div>
                    <div class="form-group">
                        <label for="mdp">Password</label>
                        <div class="input-pw-wrap">
                            <input type="password" name="mdp" id="mdp" placeholder="••••••••" required>
                            <button type="button" class="toggle-pw" onclick="togglePw('mdp', this)" aria-label="Show password">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/><circle cx="12" cy="12" r="3"/></svg>
                            </button>
                        </div>
                    </div>
                    <button type="submit" class="btn-primary">Sign In</button>
                </form>
                <p class="login-footer">
                    Don't have an account?
                    <a href="#" onclick="switchTab('register'); return false;">Register</a>
                </p>
            </div>

            <div class="tab-content" id="panel-register">
                <form method="POST" action="/register" class="login-form" onsubmit="prepareSubmit()">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="nom">Last name</label>
                            <input type="text" name="nom" id="nom" placeholder="Dupont" required>
                        </div>
                        <div class="form-group">
                            <label for="prenom">First name</label>
                            <input type="text" name="prenom" id="prenom" placeholder="Jean" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="reg-email">Email</label>
                        <input type="email" name="email" id="reg-email" placeholder="you@example.com" required>
                    </div>
                    <div class="form-group">
                        <label for="reg-mdp">Password</label>
                        <div class="input-pw-wrap">
                            <input type="password" name="password" id="reg-mdp" placeholder="••••••••" required>
                            <button type="button" class="toggle-pw" onclick="togglePw('reg-mdp', this)" aria-label="Show password">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/><circle cx="12" cy="12" r="3"/></svg>
                            </button>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="confirm">Confirm password</label>
                        <div class="input-pw-wrap">
                            <input type="password" name="confirm" id="confirm" placeholder="••••••••" required>
                            <button type="button" class="toggle-pw" onclick="togglePw('confirm', this)" aria-label="Show password">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/><circle cx="12" cy="12" r="3"/></svg>
                            </button>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Account type</label>
                        <div class="type-selector">
                            <button type="button" class="type-btn active" id="btn-client" onclick="selectType('client')">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/></svg>
                                Client
                            </button>
                            <button type="button" class="type-btn" id="btn-employee" onclick="selectType('employee')">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/></svg>
                                Employee
                            </button>
                        </div>
                        <input type="hidden" name="section" id="type-hidden" value="client">
                    </div>

                    <div id="fields-client" class="extra-fields">
                        <div class="extra-fields-label">Client information</div>
                        <div class="form-group">
                            <label for="cin-client">CIN</label>
                            <input type="text" name="cin" id="cin-client" placeholder="123 456 789 012">
                        </div>
                        <div class="form-group">
                            <label for="numero">Phone number</label>
                            <input type="tel" name="numero" id="numero" placeholder="+261 34 00 000 00">
                        </div>
                        <div class="form-group">
                            <label for="adresse">Address</label>
                            <input type="text" name="adresse" id="adresse" placeholder="Antananarivo">
                        </div>
                    </div>

                    <div id="fields-employee" class="extra-fields hidden">
                        <div class="extra-fields-label">Employee information</div>
                        <div class="form-group">
                            <label for="cin-emp">CIN</label>
                            <input type="text" name="cin" id="cin-emp" placeholder="123 456 789 012">
                        </div>
                        <div class="form-group">
                            <label for="poste">Position</label>
                            <input type="text" name="poste" id="poste" placeholder="Receptionist, Manager...">
                        </div>
                    </div>

                    <button type="submit" class="btn-primary">Create account</button>
                </form>
                <p class="login-footer">
                    Already have an account?
                    <a href="#" onclick="switchTab('signin'); return false;">Sign In</a>
                </p>
            </div>

        </div>
    </main>

    <script>
        function switchTab(tab) 
        {
            document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
            document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
            document.getElementById('tab-' + tab).classList.add('active');
            document.getElementById('panel-' + tab).classList.add('active');
        }

        function selectType(type) 
        {
            document.getElementById('type-hidden').value = type;
            document.getElementById('btn-client').classList.toggle('active', type === 'client');
            document.getElementById('btn-employee').classList.toggle('active', type === 'employee');
            document.getElementById('fields-client').classList.toggle('hidden', type !== 'client');
            document.getElementById('fields-employee').classList.toggle('hidden', type !== 'employee');

            // Désactiver le CIN du bloc caché pour qu'il ne soit pas envoyé
            document.getElementById('cin-client').disabled = (type !== 'client');
            document.getElementById('cin-emp').disabled    = (type !== 'employer');
        }

        function prepareSubmit()
        {
            // Sécurité supplémentaire : s'assurer que seul le bon CIN est actif
            const type = document.getElementById('type-hidden').value;
            document.getElementById('cin-client').disabled = (type !== 'client');
            document.getElementById('cin-emp').disabled    = (type !== 'employer');
        }

        function togglePw(id, btn) 
        {
            const input = document.getElementById(id);
            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            btn.style.opacity = isHidden ? '1' : '0.4';
        }
    </script>
    </body>
</html>