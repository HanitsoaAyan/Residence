<!-- App/View/Rapport/Voir.php -->
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($rapport['Objet']) ?> - The Avotra Residence</title>

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="/Css/Rapport.css">
</head>
<body>
    <?php require_once APP_ROOT . '/App/View/Partials/Navbar.php'; ?>

    <main class="main-content">
        <div class="email-container">

            <a href="/rapport" class="btn-back">
                <i class="fas fa-arrow-left"></i> Retour a la liste
            </a>

            <div class="email-card">
                <div class="email-subject-row">
                    <h2><?= htmlspecialchars($rapport['Objet']) ?></h2>
                    <span class="status-badge status-<?= strtolower($rapport['Statut']) === 'lu' ? 'lu' : 'envoye' ?>">
                        <?= htmlspecialchars($rapport['Statut']) ?>
                    </span>
                </div>

                <div class="email-meta">
                    <div class="email-meta-row">
                        <span class="email-meta-label">De</span>
                        <span class="email-meta-value">
                            <?= htmlspecialchars($rapport['Employer_prenom'] . ' ' . $rapport['Employer_nom']) ?>
                            <span class="email-meta-sub"><?= htmlspecialchars($rapport['Employer_email']) ?></span>
                        </span>
                    </div>
                    <div class="email-meta-row">
                        <span class="email-meta-label">A</span>
                        <span class="email-meta-value">
                            <?= htmlspecialchars($rapport['Directeur_prenom'] . ' ' . $rapport['Directeur_nom']) ?>
                            <span class="email-meta-sub"><?= htmlspecialchars($rapport['Directeur_email']) ?></span>
                        </span>
                    </div>
                    <div class="email-meta-row">
                        <span class="email-meta-label">Date</span>
                        <span class="email-meta-value">
                            <?= date('d/m/Y a H:i', strtotime($rapport['Date_envoi'])) ?>
                        </span>
                    </div>
                </div>

                <div class="email-body">
                    <p class="email-greeting">Bonjour Monsieur/Madame le Directeur,</p>

                    <div class="email-message">
                        <?= nl2br(htmlspecialchars($rapport['Contenu'])) ?>
                    </div>

                    <div class="email-signature">
                        <p>Cordialement,</p>
                        <p class="signature-name">
                            <?= htmlspecialchars($rapport['Employer_prenom'] . ' ' . $rapport['Employer_nom']) ?>
                        </p>
                        <p class="signature-poste"><?= htmlspecialchars($rapport['Poste']) ?></p>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>
</html>