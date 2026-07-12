<!-- App/View/Paiement/details.php -->
<?php 
session_require_login();
$user = session_get_user();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails paiement - The Avotra Residence</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="/Css/Paiement.css">
    <style>
        .detail-container {
            max-width: 800px;
            margin: 0 auto;
        }
        .detail-card {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.06);
            border-radius: 14px;
            padding: 30px 35px;
            margin-bottom: 20px;
        }
        .detail-card h2 {
            font-family: 'Playfair Display', serif;
            color: #ffffff;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.03);
        }
        .detail-row:last-child {
            border-bottom: none;
        }
        .detail-label {
            color: rgba(255, 255, 255, 0.5);
            font-size: 0.85rem;
        }
        .detail-value {
            color: #ffffff;
            font-weight: 500;
        }
        .detail-value .montant {
            color: #c9a84c;
            font-size: 1.2rem;
        }
        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            background: transparent;
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 8px;
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            transition: all 0.3s ease;
        }
        .btn-back:hover {
            background: rgba(255, 255, 255, 0.05);
            color: #ffffff;
        }
        .status-badge-large {
            display: inline-block;
            padding: 6px 20px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
        }
        .status-payé { background: rgba(46, 204, 113, 0.15); color: #2ecc71; border: 1px solid rgba(46, 204, 113, 0.2); }
        .status-en_attente { background: rgba(241, 196, 15, 0.15); color: #f1c40f; border: 1px solid rgba(241, 196, 15, 0.2); }
        .status-annulé { background: rgba(231, 76, 60, 0.15); color: #e74c3c; border: 1px solid rgba(231, 76, 60, 0.2); }
    </style>
</head>
<body>
    <?php require_once APP_ROOT . '/App/View/Partials/Navbar.php'; ?>
    
    <main class="main-content">
        <div class="detail-container">
            <div class="detail-card">
                <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                    <h2>
                        <i class="fas fa-credit-card" style="color: #c9a84c;"></i>
                        Détails du paiement
                    </h2>
                    <span class="status-badge-large status-<?= strtolower($paiement['Statut']) ?>">
                        <?= $paiement['Statut'] ?>
                    </span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Référence</span>
                    <span class="detail-value"><strong><?= htmlspecialchars($paiement['Reference']) ?></strong></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Client</span>
                    <span class="detail-value">
                        <?= htmlspecialchars($paiement['Prenom'] . ' ' . $paiement['Nom']) ?>
                        <br>
                        <small style="color: rgba(255,255,255,0.4);"><?= htmlspecialchars($paiement['Email']) ?></small>
                    </span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Réservation</span>
                    <span class="detail-value">#<?= $paiement['Id_reservation'] ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Logement</span>
                    <span class="detail-value">
                        <?= htmlspecialchars($paiement['Type_logement'] ?? 'Service uniquement') ?>
                        <?php if ($paiement['Logement_numero']): ?>
                            — <?= htmlspecialchars($paiement['Logement_numero']) ?>
                        <?php endif; ?>
                    </span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Montant</span>
                    <span class="detail-value montant">
                        <strong><?= number_format($paiement['Montant'], 0, ',', ' ') ?> Ar</strong>
                    </span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Mode de paiement</span>
                    <span class="detail-value">
                        <?php 
                            $modes = [
                                'carte' => 'Carte bancaire',
                                'mobile' => 'Mobile Money',
                                'especes' => 'Espèces',
                                'virement' => 'Virement bancaire'
                            ];
                            echo $modes[strtolower($paiement['Mode_paiement'])] ?? $paiement['Mode_paiement'];
                        ?>
                    </span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Date</span>
                    <span class="detail-value"><?= date('d/m/Y H:i', strtotime($paiement['Date'])) ?></span>
                </div>
                <?php if ($paiement['Commentaire']): ?>
                <div class="detail-row">
                    <span class="detail-label">Commentaire</span>
                    <span class="detail-value"><?= htmlspecialchars($paiement['Commentaire']) ?></span>
                </div>
                <?php endif; ?>
            </div>

            <div style="display: flex; gap: 15px; flex-wrap: wrap;">
                <a href="/paiement" class="btn-back">
                    <i class="fas fa-arrow-left"></i> Retour à la liste
                </a>
            </div>
        </div>
    </main>
</body>
</html>