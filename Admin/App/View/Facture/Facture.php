<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Factures - Administration</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="/Css/Admin.css">
</head>
<body>
    <?php require_once APP_ROOT . '/App/View/Partials/Navbar.php'; ?>

    <main class="main-content">
        <div class="page-header">
            <div class="header-left">
                <h1>
                    <i class="fas fa-file-invoice"></i>
                    Gestion des factures
                </h1>
                <p class="subtitle">Consulter toutes les factures émises</p>
            </div>
        </div>

        <div id="messageContainer"></div>

        <div class="table-card">
            <div class="table-header">
                <h2>
                    <i class="fas fa-list"></i>
                    Liste des factures
                </h2>
                <span class="badge-count"><?= (int)$total ?> facture(s) · <?= number_format($totalMontant, 0, ',', ' ') ?> Ar</span>
            </div>

            <?php if (!empty($factures)): ?>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Référence</th>
                                <th>Client</th>
                                <th>Réservation</th>
                                <th>Montant</th>
                                <th>Mode</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($factures as $f): ?>
                                <tr>
                                    <td>
                                        <span style="color:#c9a84c;font-weight:600;">
                                            <i class="fas fa-file-invoice"></i>
                                            <?= htmlspecialchars($f['Reference']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div><?= htmlspecialchars(($f['Prenom'] ?? '') . ' ' . ($f['Nom'] ?? '')) ?></div>
                                        <div style="font-size:0.8rem;opacity:0.6;"><?= htmlspecialchars($f['Email'] ?? '') ?></div>
                                    </td>
                                    <td>
                                        <?php if (!empty($f['Id_reservation'])): ?>
                                            #<?= (int)$f['Id_reservation'] ?>
                                        <?php else: ?>
                                            —
                                        <?php endif; ?>
                                    </td>
                                    <td style="font-weight:600;">
                                        <?= number_format((float)$f['Montant'], 0, ',', ' ') ?> Ar
                                    </td>
                                    <td>
                                        <?php if (!empty($f['Mode_paiement'])): ?>
                                            <span class="badge badge-mode">
                                                <?= htmlspecialchars($f['Mode_paiement']) ?>
                                            </span>
                                        <?php else: ?>
                                            —
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?= !empty($f['Date']) ? date('d/m/Y', strtotime($f['Date'])) : '—' ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-inbox"></i>
                    <p>Aucune facture trouvée</p>
                </div>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>