<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un utilisateur - Administration</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="/Css/Admin.css">
</head>
<body>
    <?php require_once __DIR__ . '/../Partials/Navbar.php'; ?>

    <main class="main-content">
        <div class="form-container">
            <div class="form-header">
                <h2><i class="fas fa-user-plus"></i> Ajouter un utilisateur</h2>
                <a href="/admin/users" class="btn-back">
                    <i class="fas fa-arrow-left"></i> Retour
                </a>
            </div>

            <?php if (isset($erreur)): ?>
                <div class="alert alert-error"><?= $erreur ?></div>
            <?php endif; ?>

            <?php if (isset($succes)): ?>
                <div class="alert alert-success"><?= $succes ?></div>
            <?php endif; ?>

            <form method="POST" class="form">
                <div class="form-row">
                    <div class="form-group">
                        <label>Nom <span class="required">*</span></label>
                        <input type="text" name="nom" placeholder="Dupont" required>
                    </div>
                    <div class="form-group">
                        <label>Prenom <span class="required">*</span></label>
                        <input type="text" name="prenom" placeholder="Jean" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Email <span class="required">*</span></label>
                    <input type="email" name="email" placeholder="user@exemple.com" required>
                </div>

                <div class="form-group">
                    <label>Mot de passe <span class="required">*</span></label>
                    <input type="password" name="password" placeholder="••••••••" required>
                </div>

                <div class="form-group">
                    <label>Role <span class="required">*</span></label>
                    <select name="section" id="section" required onchange="toggleCIN()">
                        <option value="">Selectionner un role</option>
                        <option value="employer">Employé</option>
                        <option value="admin">Admin</option>
                        <option value="directeur">Directeur</option>
                    </select>
                </div>

                <div class="form-group" id="cin-group" style="display:none;">
                    <label>CIN <span class="required">*</span></label>
                    <input type="text" name="cin" placeholder="EMP001">
                </div>

                <button type="submit" class="btn-submit">
                    <i class="fas fa-save"></i> Ajouter
                </button>
            </form>
        </div>
    </main>

    <script>
        function toggleCIN() {
            const section = document.getElementById('section').value;
            const cinGroup = document.getElementById('cin-group');
            if (section === 'employer') {
                cinGroup.style.display = 'block';
            } else {
                cinGroup.style.display = 'none';
            }
        }
    </script>
</body>
</html>