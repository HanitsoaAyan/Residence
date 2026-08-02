<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rapport</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="/Css/Rapport.css">
</head>
<body>
    <?php require_once APP_ROOT . '/App/View/Partials/Navbar.php'; ?>

    <main class="main-content">
        <div class="rapport-detail">
            <!-- CORRIGÉ : /directeur/rapport -->
            <a href="/directeur/rapport" class="btn-back" style="display:inline-flex; margin-bottom:20px;">
                <i class="fas fa-arrow-left"></i> Retour à la liste
            </a>

            <div class="detail-card">
                <div class="detail-header">
                    <h2><?= htmlspecialchars($rapport['Objet']) ?></h2>
                    <span class="status-badge status-<?= strtolower($rapport['Statut']) === 'lu' ? 'lu' : 'envoye' ?>">
                        <?= htmlspecialchars($rapport['Statut']) ?>
                    </span>
                </div>

                <div class="detail-meta">
                    <div class="detail-row">
                        <span class="detail-label">De</span>
                        <span class="detail-value">
                            <!-- CORRIGÉ : Employe_prenom / Employe_nom (comme dans le Model) -->
                            <?= htmlspecialchars(($rapport['Employe_prenom'] ?? '') . ' ' . ($rapport['Employe_nom'] ?? '')) ?>
                            <span style="color: rgba(255,255,255,0.3); font-size:0.8rem;">
                                (<?= htmlspecialchars($rapport['Poste'] ?? '') ?>)
                            </span>
                        </span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Date</span>
                        <span class="detail-value"><?= date('d/m/Y H:i', strtotime($rapport['Date_envoi'])) ?></span>
                    </div>
                    <?php if (!empty($rapport['Date_lecture'])): ?>
                        <div class="detail-row">
                            <span class="detail-label">Lu le</span>
                            <span class="detail-value"><?= date('d/m/Y H:i', strtotime($rapport['Date_lecture'])) ?></span>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="detail-contenu">
                    <?= nl2br(htmlspecialchars($rapport['Contenu'])) ?>
                </div>
            </div>
            <?php if (!empty($rapport['CIN_employer'])): ?>
                <div style="margin-top: 24px; padding-top: 16px; border-top: 1px solid rgba(255,255,255,0.08);">
                    <a href="/directeur/rapport/envoyer?cin=<?= urlencode($rapport['CIN_employer']) ?>&re=<?= urlencode($rapport['Objet']) ?>"
                    class="btn-add"
                    style="display:inline-flex; align-items:center; gap:8px;">
                        <i class="fas fa-reply"></i> Répondre
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>