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

    <main class="main-content">
        <div class="page-header">
            <div class="header-left">
                <h1>
                    <i class="fas fa-envelope"></i>
                    Mes rapports
                </h1>
                <p class="subtitle">Rapports envoyes au directeur</p>
            </div>
            <div class="header-right">
                <a href="/rapport/creer" class="btn-add">
                    <i class="fas fa-pen"></i> Nouveau rapport
                </a>
                <a href="/rapport/selection" class="btn-change">
                    <i class="fas fa-arrow-left"></i> Changer d'employer
                </a>
            </div>
        </div>

        <?php if ($succes): ?>
            <div class="toast toast-success" id="toast-box">
                <i class="fas fa-check-circle"></i> <?= htmlspecialchars($succes) ?>
            </div>
        <?php endif; ?>

        <div class="table-container">
            <div class="table-header">
                <h3><i class="fas fa-list-ul"></i> Rapports envoyes</h3>
                <span class="badge-count"><?= count($rapports) ?> rapport(s)</span>
            </div>

            <?php if (!empty($rapports)): ?>
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Objet</th>
                                <th>Destinataire</th>
                                <th>Date d'envoi</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($rapports as $r): ?>
                                <tr>
                                    <td><strong><?= htmlspecialchars($r['Objet']) ?></strong></td>
                                    <td>
                                        <i class="fas fa-user-tie"></i>
                                        <?= htmlspecialchars($r['Directeur_prenom'] . ' ' . $r['Directeur_nom']) ?>
                                    </td>
                                    <td><?= date('d/m/Y H:i', strtotime($r['Date_envoi'])) ?></td>
                                    <td>
                                        <span class="status-badge status-<?= strtolower($r['Statut']) === 'lu' ? 'lu' : 'envoye' ?>">
                                            <?= htmlspecialchars($r['Statut']) ?>
                                        </span>
                                        <?php if ($r['Statut'] === 'Lu' && $r['Date_lecture']): ?>
                                            <br><small class="lu-date">le <?= date('d/m/Y H:i', strtotime($r['Date_lecture'])) ?></small>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="/rapport/voir?id=<?= $r['Id_rapport'] ?>" class="btn-action btn-view">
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
                    <p>Aucun rapport envoye pour le moment</p>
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