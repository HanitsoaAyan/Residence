<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Details reservation - Administration</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="/Css/Admin.css">
    <style>
        .detail-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }
        .detail-card {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.06);
            border-radius: 12px;
            padding: 20px 24px;
        }
        .detail-card h3 {
            font-family: 'Playfair Display', serif;
            font-size: 1.1rem;
            color: #c9a84c;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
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
        .btn-back-detail {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: rgba(255, 255, 255, 0.6);
            text-decoration: none;
            transition: color 0.3s;
            margin-top: 10px;
        }
        .btn-back-detail:hover {
            color: #c9a84c;
        }
        .paiement-item {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.06);
            border-radius: 6px;
            padding: 12px 16px;
            margin-bottom: 10px;
        }
        .paiement-item:last-child {
            margin-bottom: 0;
        }
        @media (max-width: 768px) {
            .detail-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <?php require_once __DIR__ . '/../Partials/Navbar.php'; ?>

    <main class="main-content">
        <div class="form-container" style="max-width: 900px;">
            <div class="form-header">
                <h2><i class="fas fa-calendar-check"></i> Reservation #<?= $reservation['Id_reservation'] ?></h2>
                <a href="/admin/reservations" class="btn-back">
                    <i class="fas fa-arrow-left"></i> Retour
                </a>
            </div>

            <div class="detail-grid">
                <!-- Informations client -->
                <div class="detail-card">
                    <h3><i class="fas fa-user"></i> Client</h3>
                    <div class="detail-row">
                        <span class="detail-label">Nom</span>
                        <span class="detail-value"><?= htmlspecialchars($reservation['Prenom'] . ' ' . $reservation['Nom']) ?></span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Email</span>
                        <span class="detail-value"><?= htmlspecialchars($reservation['Email']) ?></span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">CIN</span>
                        <span class="detail-value"><?= htmlspecialchars($reservation['CIN_client']) ?></span>
                    </div>
                </div>

                <!-- Informations reservation -->
                <div class="detail-card">
                    <h3><i class="fas fa-info-circle"></i> Reservation</h3>
                    <div class="detail-row">
                        <span class="detail-label">Date reservation</span>
                        <span class="detail-value"><?= date('d/m/Y', strtotime($reservation['Date_reservation'])) ?></span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Statut</span>
                        <span class="detail-value">
                            <span class="status-badge status-<?= strtolower($reservation['Statut']) ?>">
                                <?= ucfirst($reservation['Statut']) ?>
                            </span>
                        </span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Nombre personnes</span>
                        <span class="detail-value"><?= $reservation['Nombre_client'] ?? 1 ?></span>
                    </div>
                </div>

                <!-- Informations logement -->
                <div class="detail-card">
                    <h3><i class="fas fa-home"></i> Logement</h3>
                    <?php if ($reservation['Logement_numero']): ?>
                        <div class="detail-row">
                            <span class="detail-label">Type</span>
                            <span class="detail-value"><?= htmlspecialchars($reservation['Type_logement']) ?></span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Numero</span>
                            <span class="detail-value">#<?= htmlspecialchars($reservation['Logement_numero']) ?></span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Superficie</span>
                            <span class="detail-value"><?= $reservation['Superficie'] ?> m²</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Capacite</span>
                            <span class="detail-value"><?= $reservation['Capacite_max'] ?> pers.</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Arrivee</span>
                            <span class="detail-value"><?= date('d/m/Y', strtotime($reservation['Date_arrivee_prevu'])) ?></span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Depart</span>
                            <span class="detail-value"><?= date('d/m/Y', strtotime($reservation['Date_depart_prevu'])) ?></span>
                        </div>
                    <?php else: ?>
                        <div class="detail-row">
                            <span class="detail-value" style="color: rgba(255,255,255,0.4);">Service uniquement</span>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Services associes -->
                <div class="detail-card">
                    <h3><i class="fas fa-concierge-bell"></i> Services</h3>
                    <?php if (!empty($services)): ?>
                        <?php foreach ($services as $s): ?>
                            <div class="paiement-item">
                                <div class="detail-row">
                                    <span class="detail-label"><?= htmlspecialchars($s['Nom']) ?></span>
                                    <span class="detail-value"><?= number_format($s['Prix'], 0, ',', ' ') ?> Ar</span>
                                </div>
                                <div class="detail-row">
                                    <span class="detail-label">Quantite</span>
                                    <span class="detail-value"><?= $s['Quantite'] ?></span>
                                </div>
                                <div class="detail-row">
                                    <span class="detail-label">Date</span>
                                    <span class="detail-value"><?= date('d/m/Y', strtotime($s['Date_service'])) ?></span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="detail-row">
                            <span class="detail-value" style="color: rgba(255,255,255,0.4);">Aucun service associe</span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Paiements -->
            <div class="detail-card" style="margin-top: 10px;">
                <h3><i class="fas fa-credit-card"></i> Paiements</h3>
                <?php if (!empty($paiements)): ?>
                    <?php foreach ($paiements as $p): ?>
                        <div class="paiement-item">
                            <div class="detail-row">
                                <span class="detail-label">Reference</span>
                                <span class="detail-value"><?= htmlspecialchars($p['Reference']) ?></span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">Montant</span>
                                <span class="detail-value"><?= number_format($p['Montant'], 0, ',', ' ') ?> Ar</span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">Mode</span>
                                <span class="detail-value"><?= ucfirst($p['Mode_paiement']) ?></span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">Date</span>
                                <span class="detail-value"><?= date('d/m/Y', strtotime($p['Date'])) ?></span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">Statut</span>
                                <span class="detail-value">
                                    <span class="status-badge status-<?= strtolower($p['Statut']) ?>">
                                        <?= ucfirst($p['Statut']) ?>
                                    </span>
                                </span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="detail-row">
                        <span class="detail-value" style="color: rgba(255,255,255,0.4);">Aucun paiement effectue</span>
                    </div>
                <?php endif; ?>
            </div>

            <a href="/admin/reservations" class="btn-back-detail">
                <i class="fas fa-arrow-left"></i> Retour à la liste
            </a>
        </div>
    </main>
</body>
</html>