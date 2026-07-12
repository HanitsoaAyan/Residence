<!-- App/View/Facture/Facture.php -->
<?php 
session_require_login();
$user = session_get_user();

// S'assurer que $factures est un tableau
if (!isset($factures) || !is_array($factures)) {
    $factures = [];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Factures - The Avotra Residence</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="/Css/Facture.css">
</head>
<body>
    <?php require_once APP_ROOT . '/App/View/Partials/Navbar.php'; ?>
    
    <main class="main-content">
        <div class="page-header">
            <div class="header-left">
                <h1>
                    <i class="fas fa-file-invoice"></i>
                    Gestion des Factures
                </h1>
                <p class="subtitle">Consultez toutes les factures generees</p>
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

        <!-- Statistiques -->
        <div class="stats-grid">
            <div class="stat-card">
                <span class="stat-icon"><i class="fas fa-file-invoice"></i></span>
                <div class="stat-info">
                    <span class="stat-label">Total factures</span>
                    <span class="stat-value"><?= $stats['total'] ?? 0 ?></span>
                </div>
            </div>
            <div class="stat-card">
                <span class="stat-icon"><i class="fas fa-envelope"></i></span>
                <div class="stat-info">
                    <span class="stat-label">Envoyees</span>
                    <span class="stat-value"><?= $stats['envoye'] ?? 0 ?></span>
                </div>
            </div>
            <div class="stat-card">
                <span class="stat-icon"><i class="fas fa-coins"></i></span>
                <div class="stat-info">
                    <span class="stat-label">Total encaisse</span>
                    <span class="stat-value"><?= number_format($stats['total_montant'] ?? 0, 0, ',', ' ') ?> Ar</span>
                </div>
            </div>
        </div>

        <!-- Tableau -->
        <div class="table-container">
            <div class="table-header">
                <h3><i class="fas fa-list-ul"></i> Liste des factures</h3>
                <span class="badge-count"><?= count($factures) ?> facture(s)</span>
            </div>

            <div id="messageContainer"></div>

            <?php if (!empty($factures)): ?>
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Reference</th>
                                <th>Client</th>
                                <th>Reservation</th>
                                <th>Montant</th>
                                <th>Date</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($factures as $f): ?>
                                <tr>
                                    <td><strong><?= htmlspecialchars($f['Reference']) ?></strong></td>
                                    <td>
                                        <?= htmlspecialchars($f['Prenom'] . ' ' . $f['Nom']) ?>
                                        <br>
                                        <small style="color: rgba(255,255,255,0.4);"><?= htmlspecialchars($f['Email']) ?></small>
                                    </td>
                                    <td>
                                        #<?= $f['Id_reservation'] ?>
                                        <br>
                                        <small style="color: rgba(255,255,255,0.3);">
                                            <?= $f['Mode_paiement'] ?>
                                        </small>
                                    </td>
                                    <td class="montant">
                                        <strong><?= number_format($f['Montant'], 0, ',', ' ') ?> Ar</strong>
                                    </td>
                                    <td><?= date('d/m/Y', strtotime($f['Date'])) ?></td>
                                    <td>
                                        <span class="status-badge status-<?= $f['Envoye'] ? 'envoye' : 'en_attente' ?>">
                                            <?php if ($f['Envoye']): ?>
                                                <i class="fas fa-check-circle"></i> Envoyee
                                            <?php else: ?>
                                                <i class="fas fa-clock"></i> En attente
                                            <?php endif; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="actions">
                                            <a href="/facture/visualiser?id=<?= $f['Id_facture'] ?>" 
                                               target="_blank" 
                                               class="btn-action btn-view" 
                                               title="Visualiser">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="/facture/telecharger?id=<?= $f['Id_facture'] ?>" 
                                               class="btn-action btn-download" 
                                               title="Telecharger PDF">
                                                <i class="fas fa-download"></i>
                                            </a>
                                            <a href="/facture/details?id=<?= $f['Id_facture'] ?>" 
                                               class="btn-action btn-info" 
                                               title="Details">
                                                <i class="fas fa-info-circle"></i>
                                            </a>
                                            <?php if (!$f['Envoye']): ?>
                                                <button class="btn-action btn-send" 
                                                        onclick="renvoyerFacture(<?= $f['Id_facture'] ?>)" 
                                                        title="Renvoyer">
                                                    <i class="fas fa-envelope"></i>
                                                </button>
                                            <?php endif; ?>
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
                    <p>Aucune facture trouvee</p>
                    <p style="font-size: 0.8rem; color: rgba(255,255,255,0.2);">
                        Les factures sont generees automatiquement apres un paiement
                    </p>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <script>
        function renvoyerFacture(id) {
            if (!confirm('Renvoyer cette facture par email au client ?')) return;
            
            const btn = event.target.closest('button');
            const originalHtml = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
            btn.disabled = true;

            fetch('/facture/renvoyer', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'id_facture=' + id
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showMessage('Succes: ' + data.message, 'success');
                    setTimeout(() => location.reload(), 1500);
                } else {
                    showMessage('Erreur: ' + data.message, 'error');
                }
            })
            .catch(() => showMessage('Erreur de connexion', 'error'))
            .finally(() => {
                btn.innerHTML = originalHtml;
                btn.disabled = false;
            });
        }

        function showMessage(message, type) {
            const container = document.getElementById('messageContainer');
            if (!container) return;
            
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