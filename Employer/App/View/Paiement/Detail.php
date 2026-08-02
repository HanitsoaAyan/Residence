<!-- App/View/Paiement/Detail.php -->
<?php 
session_require_login();
$user = session_get_user();

$statut_raw  = $paiement['Statut'] ?? '';
$statut_norm = strtolower(str_replace(
    ['é', 'è', 'É', 'È', '_', ' '],
    ['e', 'e', 'e', 'e', '', ''],
    $statut_raw
));
$est_en_attente = (strpos($statut_norm, 'attente') !== false);
$est_paye       = (strpos($statut_norm, 'pay') !== false);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails paiement</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="/Css/Paiement.css">
    <style>
        .detail-container { max-width: 800px; margin: 0 auto; }
        .detail-card {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.06);
            border-radius: 14px;
            padding: 30px 35px;
            margin-bottom: 20px;
        }
        .detail-card h2 {
            font-family: 'Playfair Display', serif;
            color: #ffffff;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.03);
        }
        .detail-row:last-child { border-bottom: none; }
        .detail-label { color: rgba(255, 255, 255, 0.5); font-size: 0.85rem; }
        .detail-value { color: #ffffff; font-weight: 500; }
        .detail-value .montant { color: #c9a84c; font-size: 1.2rem; }
        .btn-back {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 10px 20px; background: transparent;
            border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 8px;
            color: rgba(255, 255, 255, 0.7); text-decoration: none; transition: all 0.3s ease;
        }
        .btn-back:hover { background: rgba(255, 255, 255, 0.05); color: #ffffff; }
        .status-badge-large {
            display: inline-block; padding: 6px 20px; border-radius: 20px;
            font-size: 0.9rem; font-weight: 600;
        }
        .status-payé { background: rgba(46, 204, 113, 0.15); color: #2ecc71; border: 1px solid rgba(46, 204, 113, 0.2); }
        .status-en_attente { background: rgba(241, 196, 15, 0.15); color: #f1c40f; border: 1px solid rgba(241, 196, 15, 0.2); }
        .status-annulé { background: rgba(231, 76, 60, 0.15); color: #e74c3c; border: 1px solid rgba(231, 76, 60, 0.2); }
        .btn-detail-action {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 10px 20px; border-radius: 8px; border: none;
            cursor: pointer; font-weight: 500; transition: all 0.3s ease; text-decoration: none;
        }
        .btn-mark-paid {
            background: rgba(46, 204, 113, 0.15); color: #2ecc71;
            border: 1px solid rgba(46, 204, 113, 0.25);
        }
        .btn-mark-paid:hover { background: rgba(46, 204, 113, 0.3); }
        .btn-gen-facture {
            background: rgba(201, 168, 76, 0.15); color: #c9a84c;
            border: 1px solid rgba(201, 168, 76, 0.25);
        }
        .btn-gen-facture:hover { background: rgba(201, 168, 76, 0.3); }
    </style>
</head>
<body>
    <?php require_once APP_ROOT . '/App/View/Partials/Navbar.php'; ?>
    
    <main class="main-content">
        <div class="detail-container">
            <div class="detail-card">
                <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                    <h2>
                        <i class="fas fa-credit-card" style="color: #c9a84c;"></i>
                        Détails du paiement
                    </h2>
                    <span class="status-badge-large status-<?= $est_en_attente ? 'en_attente' : ($est_paye ? 'payé' : 'annulé') ?>" id="detail-statut">
                        <?= $est_paye ? 'Payé' : ($est_en_attente ? 'En attente' : htmlspecialchars($statut_raw)) ?>
                    </span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Référence</span>
                    <span class="detail-value"><strong><?= htmlspecialchars($paiement['Reference'] ?? '') ?></strong></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Client</span>
                    <span class="detail-value">
                        <?= htmlspecialchars(($paiement['Prenom'] ?? '') . ' ' . ($paiement['Nom'] ?? '')) ?>
                        <br>
                        <small style="color: rgba(255,255,255,0.4);"><?= htmlspecialchars($paiement['Email'] ?? '') ?></small>
                    </span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Réservation</span>
                    <span class="detail-value">#<?= $paiement['Id_reservation'] ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Logement</span>
                    <span class="detail-value">
                        <?= htmlspecialchars($paiement['Type_logement'] ?? 'Service uniquement') ?>
                        <?php if (!empty($paiement['Logement_numero'])): ?>
                            — <?= htmlspecialchars($paiement['Logement_numero']) ?>
                        <?php endif; ?>
                    </span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Montant</span>
                    <span class="detail-value montant">
                        <strong><?= number_format($paiement['Montant'], 0, ',', ' ') ?> Ar</strong>
                    </span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Mode de paiement</span>
                    <span class="detail-value">
                        <?php 
                            $modes = [
                                'carte' => 'Carte bancaire',
                                'mobile' => 'Mobile Money',
                                'mobile money' => 'Mobile Money',
                                'especes' => 'Espèces',
                                'espèces' => 'Espèces',
                                'virement' => 'Virement bancaire'
                            ];
                            $mk = strtolower($paiement['Mode_paiement'] ?? '');
                            echo $modes[$mk] ?? ($paiement['Mode_paiement'] ?? '');
                        ?>
                    </span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Date</span>
                    <span class="detail-value"><?= date('d/m/Y H:i', strtotime($paiement['Date'])) ?></span>
                </div>
                <?php if (!empty($paiement['Commentaire'])): ?>
                <div class="detail-row">
                    <span class="detail-label">Commentaire</span>
                    <span class="detail-value"><?= htmlspecialchars($paiement['Commentaire']) ?></span>
                </div>
                <?php endif; ?>
            </div>

            <div style="display: flex; gap: 15px; flex-wrap: wrap;" id="detail-actions">
                <a href="/paiement" class="btn-back">
                    <i class="fas fa-arrow-left"></i> Retour à la liste
                </a>

                <?php if ($est_en_attente): ?>
                    <button type="button" class="btn-detail-action btn-mark-paid" id="btn-mark-paid"
                            onclick="confirmerPaiementDetail(<?= (int)$paiement['Id_paiement'] ?>)">
                        <i class="fas fa-check"></i> Marquer comme payé
                    </button>
                <?php endif; ?>

                <?php if ($est_paye): ?>
                    <button type="button" class="btn-detail-action btn-gen-facture" id="btn-gen-facture"
                            onclick="genererFactureDetail(<?= (int)$paiement['Id_paiement'] ?>)">
                        <i class="fas fa-file-invoice"></i> Générer la facture
                    </button>
                <?php endif; ?>
            </div>

            <div id="messageContainer" style="margin-top: 15px;"></div>
        </div>
    </main>

    <script>
        function confirmerPaiementDetail(id_paiement) {
            if (!confirm('Confirmer que ce paiement a bien été reçu et le marquer comme Payé ?')) return;

            const btn = document.getElementById('btn-mark-paid');
            if (btn) {
                btn.disabled = true;
                btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Confirmation...';
            }

            fetch('/paiement/confirmer', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'id_paiement=' + id_paiement
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    showMessage(data.message, 'success');
                    const badge = document.getElementById('detail-statut');
                    if (badge) {
                        badge.className = 'status-badge-large status-payé';
                        badge.textContent = 'Payé';
                    }
                    if (btn) btn.remove();

                    const actions = document.getElementById('detail-actions');
                    if (actions && !document.getElementById('btn-gen-facture')) {
                        const invBtn = document.createElement('button');
                        invBtn.type = 'button';
                        invBtn.className = 'btn-detail-action btn-gen-facture';
                        invBtn.id = 'btn-gen-facture';
                        invBtn.innerHTML = '<i class="fas fa-file-invoice"></i> Générer la facture';
                        invBtn.onclick = function () { genererFactureDetail(id_paiement); };
                        actions.appendChild(invBtn);
                    }
                } else {
                    showMessage('Erreur : ' + (data.message || 'Échec'), 'error');
                    if (btn) {
                        btn.disabled = false;
                        btn.innerHTML = '<i class="fas fa-check"></i> Marquer comme payé';
                    }
                }
            })
            .catch(function () {
                showMessage('Erreur de connexion', 'error');
                if (btn) {
                    btn.disabled = false;
                    btn.innerHTML = '<i class="fas fa-check"></i> Marquer comme payé';
                }
            });
        }

        function genererFactureDetail(id_paiement) {
            if (!confirm('Générer la facture pour ce paiement ?')) return;

            const btn = document.getElementById('btn-gen-facture');
            if (btn) {
                btn.disabled = true;
                btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Génération...';
            }

            fetch('/paiement/generer-facture', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'id_paiement=' + id_paiement
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    showMessage('Facture générée : ' + data.reference, 'success');
                    if (btn) {
                        btn.innerHTML = '<i class="fas fa-check"></i> Facture ' + data.reference;
                        btn.disabled = true;
                    }
                } else {
                    showMessage('Erreur : ' + data.message, 'error');
                    if (btn) {
                        btn.disabled = false;
                        btn.innerHTML = '<i class="fas fa-file-invoice"></i> Générer la facture';
                    }
                }
            })
            .catch(function () {
                showMessage('Erreur de connexion', 'error');
                if (btn) {
                    btn.disabled = false;
                    btn.innerHTML = '<i class="fas fa-file-invoice"></i> Générer la facture';
                }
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
            setTimeout(function () {
                div.style.opacity = '0';
                setTimeout(function () { div.remove(); }, 500);
            }, 5000);
        }
    </script>
</body>
</html>