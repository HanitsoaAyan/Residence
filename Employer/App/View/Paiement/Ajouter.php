<?php
session_require_login();
$user = session_get_user();
?>

<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Nouveau Paiement - The Avotra Residence</title>

        <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
        <link rel="stylesheet" href="/Css/Home.css">
        <link rel="stylesheet" href="/Css/Paiement.css">
    </head>
    <body>
        <?php require_once APP_ROOT . '/App/View/Partials/Navbar.php'; ?>

        <main class="main-content">
            <div class="page-header">
                <div class="header-left">
                    <h1>
                        <i class="fas fa-plus-circle"></i>
                        Nouveau Paiement
                    </h1>
                    <p class="subtitle">Enregistrer un paiement pour une réservation</p>
                </div>
                <a href="/paiement" class="btn-back">
                    <i class="fas fa-arrow-left"></i> Retour
                </a>
            </div>

            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i> <?= $_SESSION['error'] ?>
                </div>
                <?php unset($_SESSION['error']); ?>
            <?php endif; ?>

            <div class="form-container">

                <?php if (empty($reservations)): ?>
                    <div class="empty-state">
                        <i class="fas fa-inbox"></i>
                        <p>Aucune réservation en attente de paiement</p>
                    </div>
                <?php else: ?>

                    <form method="POST" action="/paiement/ajouter" class="paiement-form">

                        <div class="form-group">
                            <label>Réservation</label>
                            <select name="id_reservation" id="id_reservation" required onchange="updateInfos()">
                                <option value="">— Sélectionner une réservation —</option>
                                <?php foreach ($reservations as $r): ?>
                                    <option value="<?= $r['Id_reservation'] ?>"
                                        data-prix-jour="<?= $r['Prix_jour'] ?? 0 ?>"
                                        data-prix-semaine="<?= $r['Prix_semaine'] ?? 0 ?>"
                                        data-prix-mois="<?= $r['Prix_mois'] ?? 0 ?>"
                                        data-client="<?= htmlspecialchars($r['Prenom'] . ' ' . $r['Nom']) ?>"
                                        data-email="<?= htmlspecialchars($r['Email']) ?>"
                                        data-logement="<?= htmlspecialchars($r['Type_logement'] . ' — ' . $r['Logement_numero']) ?>">
                                        #<?= $r['Id_reservation'] ?> —
                                        <?= htmlspecialchars($r['Prenom'] . ' ' . $r['Nom']) ?> —
                                        <?= htmlspecialchars($r['Type_logement'] ?? 'Service seul') ?>
                                        <?= $r['Logement_numero'] ? '(' . htmlspecialchars($r['Logement_numero']) . ')' : '' ?>
                                        — <?= htmlspecialchars($r['Statut']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Infos client / logement affichees dynamiquement -->
                        <div class="reservation-infos hidden" id="reservation-infos">
                            <div class="info-row">
                                <span class="info-label"><i class="fas fa-user"></i> Client</span>
                                <span class="info-value" id="info-client">—</span>
                            </div>
                            <div class="info-row">
                                <span class="info-label"><i class="fas fa-envelope"></i> Email</span>
                                <span class="info-value" id="info-email">—</span>
                            </div>
                            <div class="info-row">
                                <span class="info-label"><i class="fas fa-bed"></i> Logement</span>
                                <span class="info-value" id="info-logement">—</span>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label>Date du paiement</label>
                                <input type="date" name="date" value="<?= date('Y-m-d') ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Mode de paiement</label>
                                <select name="mode_paiement" required>
                                    <option value="Carte">Carte bancaire</option>
                                    <option value="Especes">Espèces</option>
                                    <option value="Mobile Money">Mobile Money</option>
                                    <option value="Virement">Virement bancaire</option>
                                    <option value="Cheque">Chèque</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label>Montant (Ar)</label>
                                <input type="number" name="montant" id="montant" min="0" step="100" required>
                                <small class="hint" id="prix-hint"></small>
                            </div>
                            <div class="form-group">
                                <label>Statut</label>
                                <select name="statut" required>
                                    <option value="Payé">Payé</option>
                                    <option value="En attente">En attente</option>
                                    <option value="Échoué">Échoué</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Commentaire <small>(optionnel)</small></label>
                            <textarea name="commentaire" rows="3" placeholder="Note interne sur ce paiement..."></textarea>
                        </div>

                        <button type="submit" class="btn-primary">
                            <i class="fas fa-check"></i> Enregistrer le paiement
                        </button>
                    </form>

                <?php endif; ?>
            </div>
        </main>

        <script>
            function updateInfos() {
                const select = document.getElementById('id_reservation');
                const option = select.options[select.selectedIndex];
                const infoBox = document.getElementById('reservation-infos');

                if (!option.value) {
                    infoBox.classList.add('hidden');
                    return;
                }

                document.getElementById('info-client').textContent   = option.dataset.client;
                document.getElementById('info-email').textContent    = option.dataset.email;
                document.getElementById('info-logement').textContent = option.dataset.logement;
                infoBox.classList.remove('hidden');

                const prixJour    = parseFloat(option.dataset.prixJour) || 0;
                const prixSemaine = parseFloat(option.dataset.prixSemaine) || 0;
                const prixMois    = parseFloat(option.dataset.prixMois) || 0;

                const hint = document.getElementById('prix-hint');
                let parts = [];
                if (prixJour)    parts.push(prixJour.toLocaleString('fr-FR')    + ' Ar/jour');
                if (prixSemaine) parts.push(prixSemaine.toLocaleString('fr-FR') + ' Ar/semaine');
                if (prixMois)    parts.push(prixMois.toLocaleString('fr-FR')    + ' Ar/mois');
                hint.textContent = parts.length ? 'Tarifs: ' + parts.join(' · ') : '';
            }
        </script>
    </body>
</html>