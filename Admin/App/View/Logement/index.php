<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logements - Administration</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="/Css/Admin.css">
</head>
<body>
    <?php require_once __DIR__ . '/../Partials/Navbar.php'; ?>

    <main class="main-content">
        <div class="page-header">
            <div class="header-left">
                <h1> Gestion des logements</h1>
                <p class="subtitle">Gerer tous les logements de la residence</p>
            </div>
            <br>
            <div class="header-right">
                <a href="/admin/logements/ajouter" class="btn-add">
                    <i class="fas fa-plus"></i> Ajouter un logement
                </a>
            </div>
        </div>

        <!-- Filtres -->
        <div class="filters">
            <a href="/admin/logements?filter=all" class="filter-btn <?= ($_GET['filter'] ?? 'all') === 'all' ? 'active' : '' ?>">Tous</a>
            <a href="/admin/logements?filter=Disponible" class="filter-btn <?= ($_GET['filter'] ?? '') === 'Disponible' ? 'active' : '' ?>">Disponibles</a>
            <a href="/admin/logements?filter=Occupé" class="filter-btn <?= ($_GET['filter'] ?? '') === 'Occupé' ? 'active' : '' ?>">Occupés</a>
        </div>

        <!-- Stats -->
        <div class="stats-mini">
            <div class="stat-mini">
                <span class="stat-mini-label">Total</span>
                <span class="stat-mini-value"><?= $stats['total'] ?? 0 ?></span>
            </div>
            <div class="stat-mini">
                <span class="stat-mini-label">Disponible</span>
                <span class="stat-mini-value" style="color: #2ecc71;"><?= $stats['disponible'] ?? 0 ?></span>
            </div>
            <div class="stat-mini">
                <span class="stat-mini-label">Occupé</span>
                <span class="stat-mini-value" style="color: #e74c3c;"><?= $stats['occupe'] ?? 0 ?></span>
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
                <h3><i class="fas fa-list-ul"></i> Liste des logements</h3>
                <span class="badge-count"><?= count($logements) ?> logement(s)</span>
            </div>

            <div id="messageContainer"></div>

            <?php if (!empty($logements)): ?>
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>#ID</th>
                                <th>Type</th>
                                <th>Numero</th>
                                <th>Superficie</th>
                                <th>Capacite</th>
                                <th>Statut</th>
                                <th>Prix</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($logements as $l): ?>
                                <tr>
                                    <td><strong>#<?= $l['Id_logement'] ?></strong></td>
                                    <td><?= htmlspecialchars($l['Type_logement']) ?></td>
                                    <td><?= htmlspecialchars($l['Numero']) ?></td>
                                    <td><?= $l['Superficie'] ?> m²</td>
                                    <td><?= $l['Capacite_max'] ?> pers.</td>
                                    <td>
                                        <span class="status-badge status-<?= strtolower($l['Statut']) ?>">
                                            <?= $l['Statut'] ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if ($l['Prix_jour']): ?>
                                            <?= number_format($l['Prix_jour'], 0, ',', ' ') ?> Ar/j
                                        <?php elseif ($l['Prix_mois']): ?>
                                            <?= number_format($l['Prix_mois'], 0, ',', ' ') ?> Ar/mois
                                        <?php else: ?>
                                            —
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="actions">
                                            <a href="/admin/logements/modifier?id=<?= $l['Id_logement'] ?>" class="btn-action btn-edit" title="Modifier">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button class="btn-action btn-delete" onclick="supprimerLogement(<?= $l['Id_logement'] ?>)" title="Supprimer">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-inbox"></i>
                    <p>Aucun logement trouve</p>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <script>
        function supprimerLogement(id) {
            if (!confirm('Voulez-vous vraiment supprimer ce logement ? Cette action est irreversible.')) return;

            fetch('/admin/logements/supprimer', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'id=' + id
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showMessage(data.message, 'success');
                    setTimeout(() => location.reload(), 1500);
                } else {
                    showMessage(data.message, 'error');
                }
            })
            .catch(() => showMessage('Erreur de connexion', 'error'));
        }

        function showMessage(message, type) {
            const container = document.getElementById('messageContainer');
            const div = document.createElement('div');
            div.className = 'message ' + type;
            div.textContent = message;
            container.innerHTML = '';
            container.appendChild(div);

            setTimeout(() => {
                div.style.opacity = '0';
                setTimeout(() => div.remove(), 500);
            }, 5000);
        }
    </script>
</body>
</html>