<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Qui êtes-vous ? - The Avotra Residence</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="/Css/Rapport.css">
</head>
<body>
    <main class="main-content" style="display:flex; align-items:center; justify-content:center; min-height:100vh;">
        <div class="compose-card" style="max-width:420px; width:100%;">
            <h2><i class="fas fa-user" style="color:#c9a84c;"></i> Qui êtes-vous ?</h2>
            <p class="compose-hint" style="margin-bottom:20px;">
                Sélectionnez votre nom pour accéder à vos rapports.
            </p>

            <?php if ($erreur): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($erreur) ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($employers)): ?>
                <form method="POST" action="/rapport/choisir">
                    <div class="compose-field">
                        <span class="compose-label">Employé</span>
                        <select name="cin" required style="width:100%; padding:10px; border-radius:6px; background:#1a1a1a; color:#fff; border:1px solid #333;">
                            <option value="">— Sélectionner —</option>
                            <?php foreach ($employers as $e): ?>
                                <option value="<?= htmlspecialchars($e['CIN']) ?>">
                                    <?= htmlspecialchars($e['Prenom'] . ' ' . $e['Nom']) ?> — <?= htmlspecialchars($e['Poste']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="compose-actions" style="margin-top:20px;">
                        <button type="submit" class="btn-submit">
                            <i class="fas fa-arrow-right"></i> Continuer
                        </button>
                    </div>
                </form>
            <?php else: ?>
                <p>Aucun employé enregistré.</p>
            <?php endif; ?>

            <a href="/" class="btn-back" style="margin-top:20px; display:inline-block;">
                <i class="fas fa-arrow-left"></i> Retour à l'accueil
            </a>
        </div>
    </main>
</body>
</html>