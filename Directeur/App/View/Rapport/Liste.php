<!-- App/View/Rapport/Liste.php -->
<?php
$page_title = 'Rapports';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rapports</title>

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="/Css/Rapport.css">
</head>
<body>
    <?php require_once APP_ROOT . '/App/View/Partials/Navbar.php'; ?>

    <main class="main-content">
        <div class="page-header">
            <div class="header-left">
                <h1>
                    <i class="fas fa-envelope"></i>
                    Mes rapports
                </h1>
                <p class="subtitle">Rapports reçus et envoyés</p>
            </div>
            <div class="header-right">
                <!-- CORRIGÉ : /directeur/rapport/envoyer -->
                <a href="/directeur/rapport/envoyer" class="btn-add">
                    <i class="fas fa-pen"></i> Nouveau rapport
                </a>
            </div>
        </div>

        <?php if (!empty($succes)): ?>
            <div class="toast toast-success" id="toast-box">
                <i class="fas fa-check-circle"></i> <?= htmlspecialchars($succes) ?>
            </div>
        <?php endif; ?>

        <div class="stats-mini">
            <div class="stat-mini">
                <span class="stat-mini-label">Reçus</span>
                <span class="stat-mini-value"><?= $stats['total'] ?? 0 ?></span>
            </div>
            <div class="stat-mini">
                <span class="stat-mini-label">Envoyés</span>
                <span class="stat-mini-value"><?= $stats['envoye'] ?? 0 ?></span>
            </div>
            <div class="stat-mini">
                <span class="stat-mini-label">Lus</span>
                <span class="stat-mini-value"><?= $stats['lu'] ?? 0 ?></span>
            </div>
        </div>

        <div class="table-container">
            <div class="table-header">
                <h3><i class="fas fa-list-ul"></i> Rapports</h3>
                <span class="badge-count"><?= count($rapports) ?> rapport(s)</span>
            </div>

            <?php if (!empty($rapports)): ?>
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Objet</th>
                                <th>Expéditeur / Destinataire</th>
                                <th>Date</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($rapports as $r): ?>
                                <tr>
                                    <td><strong><?= htmlspecialchars($r['Objet']) ?></strong></td>
                                    <td>
                                        <i class="fas fa-user"></i>
                                        <?php if (!empty($r['Employe_prenom']) && !empty($r['Employe_nom'])): ?>
                                            <?= htmlspecialchars($r['Employe_prenom'] . ' ' . $r['Employe_nom']) ?>
                                        <?php else: ?>
                                            —
                                        <?php endif; ?>
                                    </td>
                                    <td><?= date('d/m/Y H:i', strtotime($r['Date_envoi'])) ?></td>
                                    <td>
                                        <span class="status-badge <?= $r['Statut'] === 'Lu' ? 'status-lu' : 'status-envoye' ?>">
                                            <?= $r['Statut'] === 'Lu' ? 'Lu' : 'Envoyé' ?>
                                        </span>
                                        <?php if ($r['Statut'] === 'Lu' && !empty($r['Date_lecture'])): ?>
                                            <br><small class="lu-date">le <?= date('d/m/Y H:i', strtotime($r['Date_lecture'])) ?></small>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <!-- CORRIGÉ : /directeur/rapport/voir -->
                                        <a href="/directeur/rapport/voir?id=<?= $r['Id_rapport'] ?>" class="btn-action btn-view">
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
                    <p>Aucun rapport pour le moment</p>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const toast = document.getElementById('toast-box');
            if (toast) {
                setTimeout(() => {
                    toast.classList.add('fade-out');
                    setTimeout(() => toast.remove(), 400);
                }, 6000);
            }
        });
    </script>
</body>
</html>