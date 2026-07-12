<!-- App/View/Paiement/Paiement.php -->
<?php 
session_require_login();
$user = session_get_user();

// S'assurer que $paiements est un tableau
if (!isset($paiements) || !is_array($paiements)) {
    $paiements = [];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paiements - The Avotra Residence</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="/Css/Paiement.css">
</head>
<body>
    <?php require_once APP_ROOT . '/App/View/Partials/Navbar.php'; ?>
    
    <main class="main-content">
        <div class="page-header">
            <div class="header-left">
                <h1>
                    <i class="fas fa-credit-card"></i>
                    Gestion des Paiements
                </h1>
                <p class="subtitle">Consultez tous les paiements effectués</p>
            </div>
            <div class="header-right">
                <a href="/paiement/ajouter" class="btn-add">
                    <i class="fas fa-plus"></i> Nouveau paiement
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
                <h3><i class="fas fa-list-ul"></i> Liste des paiements</h3>
                <span class="badge-count"><?= count($paiements) ?> paiement(s)</span>
            </div>

            <?php if (!empty($paiements)): ?>
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Référence</th>
                                <th>Client</th>
                                <th>Réservation</th>
                                <th>Montant</th>
                                <th>Mode</th>
                                <th>Date</th>
                                <th>Statut</th>
                                <th>Facture</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($paiements as $p): ?>
                                <tr>
                                    <td><strong><?= htmlspecialchars($p['Reference']) ?></strong></td>
                                    <td>
                                        <?= htmlspecialchars($p['Prenom'] . ' ' . $p['Nom']) ?>
                                        <br>
                                        <small><?= htmlspecialchars($p['Email']) ?></small>
                                    </td>
                                    <td>
                                        #<?= $p['Id_reservation'] ?>
                                        <br>
                                        <small><?= htmlspecialchars($p['Type_logement'] ?? 'Service') ?></small>
                                    </td>
                                    <td class="montant">
                                        <strong><?= number_format($p['Montant'], 0, ',', ' ') ?> Ar</strong>
                                    </td>
                                    <td>
                                        <span class="mode-badge mode-<?= strtolower($p['Mode_paiement']) ?>">
                                            <?php 
                                                $modes = [
                                                    'carte' => 'Carte',
                                                    'mobile' => 'Mobile',
                                                    'especes' => 'Espèces',
                                                    'virement' => 'Virement'
                                                ];
                                                echo $modes[strtolower($p['Mode_paiement'])] ?? $p['Mode_paiement'];
                                            ?>
                                        </span>
                                    </td>
                                    <td><?= date('d/m/Y', strtotime($p['Date'])) ?></td>
                                    <td>
                                        <span class="status-badge status-<?= strtolower($p['Statut']) ?>">
                                            <?php 
                                                $status = [
                                                    'Payé' => 'Payé',
                                                    'En attente' => 'En attente',
                                                    'Annulé' => 'Annulé'
                                                ];
                                                echo $status[$p['Statut']] ?? $p['Statut'];
                                            ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if ($p['Id_facture']): ?>
                                            <span style="color: #2ecc71;">
                                                <i class="fas fa-file-invoice"></i>
                                                <?= htmlspecialchars($p['Facture_reference']) ?>
                                            </span>
                                        <?php else: ?>
                                            <span style="color: rgba(255,255,255,0.3);">—</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="/paiement/details?id=<?= $p['Id_paiement'] ?>" class="btn-action btn-view">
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
                    <p>Aucun paiement trouvé</p>
                </div>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>