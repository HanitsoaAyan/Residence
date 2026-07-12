<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservations - Administration</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="/Css/Admin.css">
</head>
<body>
    <?php require_once __DIR__ . '/../Partials/Navbar.php'; ?>

    <main class="main-content">
        <div class="page-header">
            <div class="header-left">
                <h1><i class="fas fa-calendar-check"></i> Gestion des reservations</h1>
                <p class="subtitle">Consulter toutes les reservations de la residence</p>
            </div>
        </div>

        <!-- Filtres -->
        <div class="filters">
            <a href="/admin/reservations?filter=all" class="filter-btn <?= ($_GET['filter'] ?? 'all') === 'all' ? 'active' : '' ?>">Tous</a>
            <a href="/admin/reservations?filter=en_attente" class="filter-btn <?= ($_GET['filter'] ?? '') === 'en_attente' ? 'active' : '' ?>">En attente</a>
            <a href="/admin/reservations?filter=confirmée" class="filter-btn <?= ($_GET['filter'] ?? '') === 'confirmée' ? 'active' : '' ?>">Confirmée</a>
            <a href="/admin/reservations?filter=refusée" class="filter-btn <?= ($_GET['filter'] ?? '') === 'refusée' ? 'active' : '' ?>">Refusée</a>
            <a href="/admin/reservations?filter=annulée" class="filter-btn <?= ($_GET['filter'] ?? '') === 'annulée' ? 'active' : '' ?>">Annulée</a>
            <a href="/admin/reservations?filter=terminée" class="filter-btn <?= ($_GET['filter'] ?? '') === 'terminée' ? 'active' : '' ?>">Terminée</a>
        </div>

        <!-- Stats -->
        <div class="stats-mini">
            <div class="stat-mini">
                <span class="stat-mini-label">Total</span>
                <span class="stat-mini-value"><?= $stats['total'] ?? 0 ?></span>
            </div>
            <div class="stat-mini">
                <span class="stat-mini-label">En attente</span>
                <span class="stat-mini-value" style="color: #f1c40f;"><?= $stats['en_attente'] ?? 0 ?></span>
            </div>
            <div class="stat-mini">
                <span class="stat-mini-label">Confirmée</span>
                <span class="stat-mini-value" style="color: #2ecc71;"><?= $stats['confirmee'] ?? 0 ?></span>
            </div>
            <div class="stat-mini">
                <span class="stat-mini-label">Refusée</span>
                <span class="stat-mini-value" style="color: #e74c3c;"><?= $stats['refusee'] ?? 0 ?></span>
            </div>
            <div class="stat-mini">
                <span class="stat-mini-label">Annulée</span>
                <span class="stat-mini-value" style="color: #95a5a6;"><?= $stats['annulee'] ?? 0 ?></span>
            </div>
            <div class="stat-mini">
                <span class="stat-mini-label">Terminée</span>
                <span class="stat-mini-value" style="color: #3498db;"><?= $stats['terminee'] ?? 0 ?></span>
            </div>
        </div>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?= $_SESSION['success'] ?>
            </div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i> <?= $_SESSION['error'] ?>
            </div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <div class="table-container">
            <div class="table-header">
                <h3><i class="fas fa-list-ul"></i> Liste des reservations</h3>
                <span class="badge-count"><?= count($reservations) ?> reservation(s)</span>
            </div>

            <?php if (!empty($reservations)): ?>
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Client</th>
                                <th>Logement</th>
                                <th>Arrivee</th>
                                <th>Depart</th>
                                <th>Statut</th>
                                <th>Paiements</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($reservations as $r): ?>
                                <tr>
                                    <td><strong>#<?= $r['Id_reservation'] ?></strong></td>
                                    <td>
                                        <?= htmlspecialchars($r['Prenom'] . ' ' . $r['Nom']) ?>
                                        <br>
                                        <small style="color: rgba(255,255,255,0.4);"><?= htmlspecialchars($r['Email']) ?></small>
                                    </td>
                                    <td>
                                        <?php if ($r['Logement_numero']): ?>
                                            <?= htmlspecialchars($r['Type_logement']) ?>
                                            <br>
                                            <small style="color: rgba(255,255,255,0.3);">#<?= htmlspecialchars($r['Logement_numero']) ?></small>
                                        <?php else: ?>
                                            <span style="color: rgba(255,255,255,0.3);">Service uniquement</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= $r['Date_arrivee_prevu'] ? date('d/m/Y', strtotime($r['Date_arrivee_prevu'])) : '—' ?></td>
                                    <td><?= $r['Date_depart_prevu'] ? date('d/m/Y', strtotime($r['Date_depart_prevu'])) : '—' ?></td>
                                    <td>
                                        <span class="status-badge status-<?= strtolower($r['Statut']) ?>">
                                            <?= ucfirst($r['Statut']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if ($r['nb_paiements'] > 0): ?>
                                            <span style="color: #2ecc71;">
                                                <i class="fas fa-check-circle"></i> <?= $r['nb_paiements'] ?>
                                            </span>
                                        <?php else: ?>
                                            <span style="color: rgba(255,255,255,0.3);">—</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="/admin/reservations/details?id=<?= $r['Id_reservation'] ?>" class="btn-action btn-view" title="Voir details">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-inbox"></i>
                    <p>Aucune reservation trouvee</p>
                </div>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>