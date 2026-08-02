<!-- App/View/Rapport/Voir.php (côté Employé) -->
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($rapport['Objet']) ?></title>

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="/Css/Rapport.css">
</head>
<body>

<?php
    $from_directeur = (($rapport['Expediteur'] ?? 'employer') === 'directeur');

    if ($from_directeur) {
        $from_name  = trim(($rapport['Directeur_prenom'] ?? '') . ' ' . ($rapport['Directeur_nom'] ?? ''));
        $from_email = $rapport['Directeur_email'] ?? 'Directeur';
        $to_name    = trim(($rapport['Employer_prenom'] ?? '') . ' ' . ($rapport['Employer_nom'] ?? ''));
        $to_email   = $rapport['Employer_email'] ?? '';
        $greeting   = 'Bonjour ' . ($rapport['Employer_prenom'] ?? '') . ',';
        $sig_name   = $from_name;
        $sig_poste  = 'Directeur — The Avotra Residence';
    } else {
        // Message envoyé PAR l'employé
        $from_name  = trim(($rapport['Employer_prenom'] ?? '') . ' ' . ($rapport['Employer_nom'] ?? ''));
        $from_email = $rapport['Employer_email'] ?? '';
        $to_name    = trim(($rapport['Directeur_prenom'] ?? '') . ' ' . ($rapport['Directeur_nom'] ?? ''));
        $to_email   = $rapport['Directeur_email'] ?? '';
        $greeting   = 'Bonjour Monsieur/Madame le Directeur,';
        $sig_name   = $from_name;
        $sig_poste  = $rapport['Poste'] ?? 'Employé';
    }
?>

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
                            <?= htmlspecialchars($from_name) ?>
                            <span class="email-meta-sub"><?= htmlspecialchars($from_email) ?></span>
                        </span>
                    </div>
                    <div class="email-meta-row">
                        <span class="email-meta-label">A</span>
                        <span class="email-meta-value">
                            <?= htmlspecialchars($to_name) ?>
                            <span class="email-meta-sub"><?= htmlspecialchars($to_email) ?></span>
                        </span>
                    </div>
                    <div class="email-meta-row">
                        <span class="email-meta-label">Date</span>
                        <span class="email-meta-value">
                            <?= date('d/m/Y à H:i', strtotime($rapport['Date_envoi'])) ?>
                        </span>
                    </div>
                    <?php if (!empty($rapport['Date_lecture'])): ?>
                        <div class="email-meta-row">
                            <span class="email-meta-label">Lu le</span>
                            <span class="email-meta-value">
                                <?= date('d/m/Y à H:i', strtotime($rapport['Date_lecture'])) ?>
                            </span>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="email-body">
                    <p class="email-greeting"><?= htmlspecialchars($greeting) ?></p>

                    <div class="email-message">
                        <?= nl2br(htmlspecialchars($rapport['Contenu'])) ?>
                    </div>

                    <div class="email-signature">
                        <p>Cordialement,</p>
                        <p class="signature-name"><?= htmlspecialchars($sig_name) ?></p>
                        <p class="signature-poste"><?= htmlspecialchars($sig_poste) ?></p>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>
</html>