<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Services - Administration</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="/Css/Admin.css">
</head>
<body>
    <?php require_once __DIR__ . '/../Partials/Navbar.php'; ?>

    <main class="main-content">
        <div class="page-header">
            <div class="header-left">
                <h1><i class="fas fa-concierge-bell"></i> Gestion des services</h1>
                <p class="subtitle">Gerer tous les services de la residence</p>
            </div>
            <div class="header-right">
                <a href="/admin/services/ajouter" class="btn-add">
                    <i class="fas fa-plus"></i> Ajouter un service
                </a>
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
                <h3><i class="fas fa-list-ul"></i> Liste des services</h3>
                <span class="badge-count"><?= count($services) ?> service(s)</span>
            </div>

            <div id="messageContainer"></div>

            <?php if (!empty($services)): ?>
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>#ID</th>
                                <th>Nom</th>
                                <th>Heure</th>
                                <th>Prix</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($services as $s): ?>
                                <tr>
                                    <td><strong>#<?= $s['Id_service'] ?></strong></td>
                                    <td><?= htmlspecialchars($s['Nom']) ?></td>
                                    <td><?= date('H:i', strtotime($s['Heure_service'])) ?></td>
                                    <td><?= number_format($s['Prix'], 0, ',', ' ') ?> Ar</td>
                                    <td>
                                        <span class="status-badge status-<?= strtolower($s['Statut']) ?>">
                                            <?= $s['Statut'] ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="actions">
                                            <a href="/admin/services/modifier?id=<?= $s['Id_service'] ?>" class="btn-action btn-edit" title="Modifier">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button class="btn-action btn-delete" onclick="supprimerService(<?= $s['Id_service'] ?>)" title="Supprimer">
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
                    <p>Aucun service trouve</p>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <script>
        function supprimerService(id) {
            if (!confirm('Voulez-vous vraiment supprimer ce service ? Cette action est irreversible.')) return;

            fetch('/admin/services/supprimer', {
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