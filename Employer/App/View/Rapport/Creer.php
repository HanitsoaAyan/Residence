<!-- App/View/Rapport/Creer.php -->
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouveau rapport - The Avotra Residence</title>

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="/Css/Rapport.css">
</head>
<body>
    <?php require_once APP_ROOT . '/App/View/Partials/Navbar.php'; ?>

    <main class="main-content">
        <div class="compose-container">
            <div class="compose-card">
                <h2><i class="fas fa-pen" style="color: #c9a84c;"></i> Nouveau rapport</h2>

                <?php if ($erreur): ?>
                    <div class="alert alert-error">
                        <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($erreur) ?>
                    </div>
                <?php endif; ?>

                <?php if ($directeur): ?>
                    <form method="POST" action="/rapport/creer">
                        <div class="compose-field compose-to">
                            <span class="compose-label">A</span>
                            <span class="compose-value">
                                <?= htmlspecialchars($directeur['Prenom'] . ' ' . $directeur['Nom']) ?>
                                <span class="compose-role">Directeur</span>
                            </span>
                        </div>

                        <div class="compose-field">
                            <span class="compose-label">Objet</span>
                            <input type="text" name="objet" placeholder="Objet du rapport" 
                                   value="<?= htmlspecialchars($_POST['objet'] ?? '') ?>" required>
                        </div>

                        <div class="compose-field compose-body">
                            <span class="compose-label">Message</span>
                            <textarea name="contenu" rows="12" 
                                      placeholder="Ecrivez votre rapport ici..."><?= htmlspecialchars($_POST['contenu'] ?? '') ?></textarea>
                            <p class="compose-hint">
                                La formule de politesse et la signature sont ajoutees automatiquement a l'envoi.
                            </p>
                        </div>

                        <div class="compose-actions">
                            <button type="submit" class="btn-submit">
                                <i class="fas fa-paper-plane"></i> Envoyer
                            </button>
                            <a href="/rapport" class="btn-cancel">Annuler</a>
                        </div>
                    </form>
                <?php else: ?>
                    <p class="compose-hint">Aucun directeur disponible pour recevoir ce rapport actuellement.</p>
                <?php endif; ?>
            </div>
        </div>
    </main>
</body>
</html>