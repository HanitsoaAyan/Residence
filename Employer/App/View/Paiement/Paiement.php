<?php 
session_require_login();
$user = session_get_user();

if (!isset($paiements) || !is_array($paiements)) 
{
    $paiements = [];
}
?>

<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Paiements</title>
        
        <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
        <link rel="stylesheet" href="/Css/Paiement.css">
        <style>
            .status-clickable {
                cursor: pointer;
                transition: all 0.25s ease;
                font: inherit;
                font-size: 0.65rem;
                font-weight: 500;
                letter-spacing: 0.5px;
                text-transform: uppercase;
                padding: 3px 12px;
                border-radius: 20px;
                border: 1px solid rgba(241, 196, 15, 0.15);
                background: rgba(241, 196, 15, 0.12);
                color: #f1c40f;
            }
            .status-clickable:hover {
                background: rgba(46, 204, 113, 0.2);
                color: #2ecc71;
                border-color: rgba(46, 204, 113, 0.35);
                transform: scale(1.05);
            }
            .btn-confirm {
                background: rgba(46, 204, 113, 0.1);
                color: #2ecc71;
            }
            .btn-confirm:hover {
                background: rgba(46, 204, 113, 0.25);
            }
        </style>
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

            <div id="messageContainer"></div>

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
                                    <?php
                                        $statut_raw  = $p['Statut'] ?? '';
                                        $statut_norm = strtolower(str_replace(
                                            ['é', 'è', 'É', 'È', '_', ' '],
                                            ['e', 'e', 'e', 'e', '', ''],
                                            $statut_raw
                                        ));
                                        $est_en_attente = (strpos($statut_norm, 'attente') !== false);
                                        $est_paye       = (strpos($statut_norm, 'pay') !== false);
                                    ?>
                                    <tr id="row-paiement-<?= $p['Id_paiement'] ?>">
                                        <td><strong><?= htmlspecialchars($p['Reference'] ?? '') ?></strong></td>
                                        <td>
                                            <?= htmlspecialchars(($p['Prenom'] ?? '') . ' ' . ($p['Nom'] ?? '')) ?>
                                            <br>
                                            <small><?= htmlspecialchars($p['Email'] ?? '') ?></small>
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
                                            <span class="mode-badge mode-<?= strtolower(str_replace(' ', '', $p['Mode_paiement'] ?? '')) ?>">
                                                <?php 
                                                    $modes = [
                                                        'carte' => 'Carte',
                                                        'mobile' => 'Mobile',
                                                        'mobilemoney' => 'Mobile',
                                                        'especes' => 'Espèces',
                                                        'espèces' => 'Espèces',
                                                        'virement' => 'Virement'
                                                    ];
                                                    $mode_key = strtolower(str_replace([' ', 'é'], ['', 'e'], $p['Mode_paiement'] ?? ''));
                                                    echo $modes[$mode_key] ?? ($p['Mode_paiement'] ?? '');
                                                ?>
                                            </span>
                                        </td>
                                        <td><?= date('d/m/Y', strtotime($p['Date'])) ?></td>
                                        <td>
                                            <?php if ($est_en_attente): ?>
                                                <button type="button"
                                                        class="status-badge status-en_attente status-clickable"
                                                        id="btn-statut-<?= $p['Id_paiement'] ?>"
                                                        onclick="confirmerPaiement(<?= $p['Id_paiement'] ?>)"
                                                        title="Cliquer pour marquer comme Payé">
                                                    En attente
                                                </button>
                                            <?php else: ?>
                                                <span class="status-badge status-<?= $est_paye ? 'payé' : 'annulé' ?>">
                                                    <?= $est_paye ? 'Payé' : htmlspecialchars($statut_raw) ?>
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="cell-facture-<?= $p['Id_paiement'] ?>">
                                            <?php if (!empty($p['Id_facture'])): ?>
                                                <span style="color: #2ecc71;">
                                                    <i class="fas fa-file-invoice"></i>
                                                    <?= htmlspecialchars($p['Facture_reference']) ?>
                                                </span>
                                            <?php else: ?>
                                                <span style="color: rgba(255,255,255,0.3);">—</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="actions" id="actions-<?= $p['Id_paiement'] ?>">
                                                <a href="/paiement/details?id=<?= $p['Id_paiement'] ?>" class="btn-action btn-view" title="Voir les détails">
                                                    <i class="fas fa-eye"></i>
                                                </a>

                                                <?php if ($est_en_attente): ?>
                                                    <button class="btn-action btn-confirm"
                                                            id="btn-confirmer-<?= $p['Id_paiement'] ?>"
                                                            onclick="confirmerPaiement(<?= $p['Id_paiement'] ?>)"
                                                            title="Marquer comme payé">
                                                        <i class="fas fa-check"></i>
                                                    </button>
                                                <?php endif; ?>

                                                <?php if (empty($p['Id_facture']) && $est_paye): ?>
                                                    <button class="btn-action btn-invoice"
                                                            id="btn-facture-<?= $p['Id_paiement'] ?>"
                                                            onclick="genererFacture(<?= $p['Id_paiement'] ?>)"
                                                            title="Générer la facture">
                                                        <i class="fas fa-file-invoice"></i>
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
                        <p>Aucun paiement trouvé</p>
                    </div>
                <?php endif; ?>
            </div>
        </main>

                <script>
            function confirmerPaiement(id_paiement) {
                showMessage('Confirmation en cours...', 'info');

                const statutBtn = document.getElementById('btn-statut-' + id_paiement);
                const confirmBtn = document.getElementById('btn-confirmer-' + id_paiement);

                if (statutBtn) {
                    statutBtn.disabled = true;
                    statutBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                }
                if (confirmBtn) {
                    confirmBtn.disabled = true;
                }

                fetch('/paiement/confirmer', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: 'id_paiement=' + id_paiement
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showMessage(data.message, 'success');

                        if (statutBtn) {
                            const span = document.createElement('span');
                            span.className = 'status-badge status-payé';
                            span.textContent = 'Payé';
                            statutBtn.replaceWith(span);
                        }

                        if (confirmBtn) confirmBtn.remove();

                        const actions = document.getElementById('actions-' + id_paiement);
                        if (actions && !document.getElementById('btn-facture-' + id_paiement)) {
                            const invBtn = document.createElement('button');
                            invBtn.className = 'btn-action btn-invoice';
                            invBtn.id = 'btn-facture-' + id_paiement;
                            invBtn.title = 'Générer la facture';
                            invBtn.innerHTML = '<i class="fas fa-file-invoice"></i>';
                            invBtn.onclick = function () { genererFacture(id_paiement); };
                            actions.appendChild(invBtn);
                        }
                    } else {
                        showMessage('Erreur : ' + (data.message || 'Echec'), 'error');
                        if (statutBtn) {
                            statutBtn.disabled = false;
                            statutBtn.textContent = 'En attente';
                        }
                        if (confirmBtn) confirmBtn.disabled = false;
                    }
                })
                .catch(function () {
                    showMessage('Erreur de connexion', 'error');
                    if (statutBtn) {
                        statutBtn.disabled = false;
                        statutBtn.textContent = 'En attente';
                    }
                    if (confirmBtn) confirmBtn.disabled = false;
                });
            }

            function genererFacture(id_paiement) {
                showMessage('Generation de la facture...', 'info');

                const btn = document.getElementById('btn-facture-' + id_paiement);
                const originalHtml = btn ? btn.innerHTML : '';
                if (btn) {
                    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                    btn.disabled = true;
                }

                fetch('/paiement/generer-facture', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: 'id_paiement=' + id_paiement
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showMessage('Facture generee : ' + data.reference, 'success');

                        const cell = document.querySelector('.cell-facture-' + id_paiement);
                        if (cell) {
                            cell.innerHTML = '<span style="color: #2ecc71;"><i class="fas fa-file-invoice"></i> ' + data.reference + '</span>';
                        }
                        if (btn) btn.remove();
                    } else {
                        showMessage('Erreur : ' + (data.message || 'Echec'), 'error');
                        if (btn) {
                            btn.innerHTML = originalHtml;
                            btn.disabled = false;
                        }
                    }
                })
                .catch(function () {
                    showMessage('Erreur de connexion', 'error');
                    if (btn) {
                        btn.innerHTML = originalHtml;
                        btn.disabled = false;
                    }
                });
            }

            function showMessage(message, type) {
                const container = document.getElementById('messageContainer');
                if (!container) return;

                const div = document.createElement('div');
                div.className = 'message ' + type;
                div.textContent = message;
                div.style.transition = 'opacity 0.4s';
                container.innerHTML = '';
                container.appendChild(div);

                setTimeout(function () {
                    div.style.opacity = '0';
                    setTimeout(function () { div.remove(); }, 400);
                }, 10000);
            }
        </script>
    </body>
</html>