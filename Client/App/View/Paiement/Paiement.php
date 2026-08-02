<!-- App/View/Paiement/Paiement.php -->
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paiement - The Avotra Residence</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,400&family=Jost:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="/Css/Home.css">
    <link rel="stylesheet" href="/Css/Paiement.css">
</head>
<body>
    <?php require_once dirname(dirname(__FILE__)) . '/Partials/Navbar.php'; ?>
    
    <main class="paiement-page">
        <div class="paiement-container">
            <!-- Header -->
            <div class="paiement-header">
                <span class="paiement-badge">
                    <i class="fas fa-lock"></i> Paiement sécurisé
                </span>
                <h1>Finaliser votre paiement</h1>
                <p class="subtitle">Choisissez votre mode de paiement pour confirmer votre réservation</p>
            </div>

            <!-- Résumé de la réservation -->
            <div class="reservation-summary">
                <div class="summary-header">
                    <span class="summary-title">
                        <i class="fas fa-receipt"></i> Récapitulatif
                    </span>
                    <span class="summary-status status-confirmed">
                        <i class="fas fa-check-circle"></i> Confirmée
                    </span>
                </div>
                
                <div class="summary-body">
                    <div class="summary-row">
                        <span class="summary-label">
                            <i class="fas fa-hashtag"></i> Réservation
                        </span>
                        <span class="summary-value">#<?= $reservation['Id_reservation'] ?></span>
                    </div>
                    
                    <?php if ($reservation['Type_logement']): ?>
                    <div class="summary-row">
                        <span class="summary-label">
                            <i class="fas fa-home"></i> Logement
                        </span>
                        <span class="summary-value">
                            <?= htmlspecialchars($reservation['Type_logement']) ?>
                            <span class="summary-tag"><?= htmlspecialchars($reservation['Logement_numero']) ?></span>
                        </span>
                    </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($services)): ?>
                    <div class="summary-row">
                        <span class="summary-label">
                            <i class="fas fa-concierge-bell"></i> Services
                        </span>
                        <span class="summary-value">
                            <?php 
                            $service_names = array_map(function($s) { 
                                return $s['Nom'] . ' <span class="summary-tag">x' . $s['Quantite'] . '</span>'; 
                            }, $services);
                            echo implode(', ', $service_names);
                            ?>
                        </span>
                    </div>
                    <?php endif; ?>
                    
                    <?php if ($reservation['Date_arrivee_prevu']): ?>
                    <div class="summary-row">
                        <span class="summary-label">
                            <i class="fas fa-calendar-alt"></i> Dates
                        </span>
                        <span class="summary-value">
                            <?= date('d/m/Y', strtotime($reservation['Date_arrivee_prevu'])) ?>
                            <i class="fas fa-arrow-right summary-arrow"></i>
                            <?= date('d/m/Y', strtotime($reservation['Date_depart_prevu'])) ?>
                        </span>
                    </div>
                    <?php endif; ?>
                </div>
                
                <div class="summary-total">
                    <span class="total-label">Total à payer</span>
                    <span class="total-amount">
                        <?= number_format($montant, 0, ',', ' ') ?>
                        <span class="total-currency">Ar</span>
                    </span>
                </div>
            </div>

            <!-- Méthodes de paiement -->
            <div class="payment-methods">
                <h2>
                    <i class="fas fa-credit-card"></i>
                    Mode de paiement
                </h2>
                <p class="payment-subtitle">Choisissez comment vous souhaitez payer</p>
                
                <div class="payment-options">
                    <button class="payment-option" onclick="choisirPaiement('carte')" id="opt-carte">
                        <div class="payment-option-icon">
                            <i class="fas fa-credit-card"></i>
                        </div>
                        <div class="payment-option-content">
                            <span class="payment-option-title">Carte bancaire</span>
                            <span class="payment-option-desc">Visa, Mastercard, American Express</span>
                        </div>
                        <span class="payment-option-check">
                            <i class="fas fa-check-circle"></i>
                        </span>
                    </button>
                    
                    <button class="payment-option" onclick="choisirPaiement('mobile')" id="opt-mobile">
                        <div class="payment-option-icon">
                            <i class="fas fa-mobile-alt"></i>
                        </div>
                        <div class="payment-option-content">
                            <span class="payment-option-title">Mobile Money</span>
                            <span class="payment-option-desc">Orange Money, Mvola, Airtel Money</span>
                        </div>
                        <span class="payment-option-check">
                            <i class="fas fa-check-circle"></i>
                        </span>
                    </button>
                    
                    <button class="payment-option" onclick="choisirPaiement('especes')" id="opt-especes">
                        <div class="payment-option-icon">
                            <i class="fas fa-money-bill-wave"></i>
                        </div>
                        <div class="payment-option-content">
                            <span class="payment-option-title">Espèces</span>
                            <span class="payment-option-desc">Paiement à l'accueil de la résidence</span>
                        </div>
                        <span class="payment-option-check">
                            <i class="fas fa-check-circle"></i>
                        </span>
                    </button>
                </div>
            </div>

            <!-- Détails du paiement -->
            <div id="paymentDetails" class="payment-details" style="display: none;">
                <div class="payment-details-content">
                    <div class="payment-details-icon">
                        <i class="fas fa-info-circle"></i>
                    </div>
                    <div class="payment-details-text">
                        <h4 id="paymentTitle">Instructions</h4>
                        <p id="paymentInstructions"></p>
                    </div>
                </div>

                <!-- Champs Carte bancaire -->
                <div id="fields-carte" class="payment-extra-fields" style="display:none;">
                    <div class="form-group">
                        <label>Banque</label>
                        <input type="text" id="carte-banque" placeholder="Ex: BOA, BNI, BFV...">
                    </div>
                    <div class="form-group">
                        <label>Numéro de compte</label>
                        <input type="text" id="carte-numero" placeholder="XXXX XXXX XXXX XXXX">
                    </div>
                    <div class="form-group">
                        <label>Nom du titulaire</label>
                        <input type="text" id="carte-nom" placeholder="Nom complet sur la carte">
                    </div>
                </div>

                <!-- Champs Mobile Money -->
                <div id="fields-mobile" class="payment-extra-fields" style="display:none;">
                    <div class="form-group">
                        <label>Opérateur</label>
                        <input type="text" id="mobile-operateur" placeholder="Ex: Orange Money, Mvola, Airtel Money">
                    </div>
                    <div class="form-group">
                        <label>Numéro Mobile Money</label>
                        <input type="text" id="mobile-numero" placeholder="034 XX XXX XX">
                    </div>
                    <div class="form-group">
                        <label>Nom du titulaire</label>
                        <input type="text" id="mobile-nom" placeholder="Nom complet">
                    </div>
                </div>

                <!-- Espèces : rien à remplir -->
                <div id="fields-especes" class="payment-extra-fields" style="display:none;">
                    <p class="payment-wait-msg">
                        <i class="fas fa-hourglass-half"></i>
                        Veuillez vous présenter à la réception avec le montant indiqué. Un membre de notre équipe vous attend.
                    </p>
                </div>

                <button class="btn-confirmer-paiement" onclick="confirmerPaiement()">
                    <i class="fas fa-check"></i> Confirmer le paiement
                </button>
                <button class="btn-annuler-paiement" onclick="annulerPaiement()">
                    <i class="fas fa-times"></i> Annuler
                </button>
            </div>

            <!-- Footer -->
            <div class="paiement-footer">
                <a href="/home" class="back-link">
                    <i class="fas fa-arrow-left"></i> Retour à l'accueil
                </a>
                <span class="secure-badge">
                    <i class="fas fa-shield-alt"></i> Paiement 100% sécurisé
                </span>
            </div>
        </div>
    </main>

    <!-- Modal de confirmation -->
    <div id="confirmationModal" class="modal" style="display: none;">
        <div class="modal-content">
            <div class="modal-icon success">
                <i class="fas fa-check-circle"></i>
            </div>
            <h2>Paiement confirmé !</h2>
            <p id="modalMessage">Votre paiement a été effectué avec succès.</p>
            <div class="modal-amount" id="modalAmount"></div>
            <button class="modal-btn" onclick="fermerModal()">
                <i class="fas fa-home"></i> Retour à l'accueil
            </button>
        </div>
    </div>

    <script>
        let selectedMode = null;
        const idReservation = <?= $reservation['Id_reservation'] ?>;
        const montantTotal = <?= $montant ?>;

        function choisirPaiement(mode) {
            selectedMode = mode;

            document.querySelectorAll('.payment-option').forEach(btn => btn.classList.remove('selected'));
            document.getElementById('opt-' + mode).classList.add('selected');

            document.querySelectorAll('.payment-extra-fields').forEach(el => el.style.display = 'none');
            document.getElementById('fields-' + mode).style.display = 'block';

            const details = document.getElementById('paymentDetails');
            const instructions = document.getElementById('paymentInstructions');
            const title = document.getElementById('paymentTitle');

            const options = {
                'carte': {
                    title: 'Paiement par carte bancaire',
                    instructions: 'Renseignez les informations de votre carte pour finaliser le paiement.'
                },
                'mobile': {
                    title: 'Paiement Mobile Money',
                    instructions: 'Renseignez votre numéro Mobile Money et votre nom pour valider le paiement.'
                },
                'especes': {
                    title: 'Paiement en espèces',
                    instructions: 'Aucune information n\'est requise. Rendez-vous à la réception pour régler.'
                }
            };

            const option = options[mode] || options['carte'];
            title.textContent = option.title;
            instructions.textContent = option.instructions;
            details.style.display = 'block';

            details.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }

        function confirmerPaiement() {
            if (!selectedMode) {
                document.querySelector('.payment-options').style.border = '2px solid #e74c3c';
                setTimeout(() => {
                    document.querySelector('.payment-options').style.border = 'none';
                }, 2000);
                alert('Veuillez choisir un mode de paiement.');
                return;
            }

            let numero_compte = '';
            let nom_titulaire = '';
            let etablissement = '';

            if (selectedMode === 'carte') {
                etablissement = document.getElementById('carte-banque').value.trim();
                numero_compte = document.getElementById('carte-numero').value.trim();
                nom_titulaire = document.getElementById('carte-nom').value.trim();
                if (!etablissement || !numero_compte || !nom_titulaire) {
                    alert('Veuillez renseigner la banque, le numéro de compte et le nom du titulaire.');
                    return;
                }
            } else if (selectedMode === 'mobile') {
                etablissement = document.getElementById('mobile-operateur').value.trim();
                numero_compte = document.getElementById('mobile-numero').value.trim();
                nom_titulaire = document.getElementById('mobile-nom').value.trim();
                if (!etablissement || !numero_compte || !nom_titulaire) {
                    alert('Veuillez renseigner l\'opérateur, votre numéro et votre nom.');
                    return;
                }
            }

            const btn = document.querySelector('.btn-confirmer-paiement');
            const originalText = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Traitement en cours...';
            btn.disabled = true;

            const params = new URLSearchParams({
                id_reservation: idReservation,
                mode_paiement: selectedMode,
                numero_compte: numero_compte,
                nom_titulaire: nom_titulaire,
                etablissement: etablissement
            });

            fetch('/api/payer', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: params.toString()
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('modalMessage').textContent = data.message;
                    document.getElementById('modalAmount').textContent =
                        'Montant : ' + new Intl.NumberFormat('fr-FR').format(data.montant) + ' Ar';
                    document.getElementById('confirmationModal').style.display = 'flex';
                    document.getElementById('paymentDetails').style.display = 'none';
                } else {
                    alert(data.message);
                }
            })
            .catch(() => {
                alert('Erreur de connexion au serveur. Veuillez réessayer.');
            })
            .finally(() => {
                btn.innerHTML = originalText;
                btn.disabled = false;
            });
        }

        function annulerPaiement() {
            document.getElementById('paymentDetails').style.display = 'none';
            document.querySelectorAll('.payment-option').forEach(btn => btn.classList.remove('selected'));
            document.querySelectorAll('.payment-extra-fields').forEach(el => el.style.display = 'none');
            selectedMode = null;
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function fermerModal() {
            document.getElementById('confirmationModal').style.display = 'none';
            window.location.href = '/home';
        }

        window.onclick = function(event) {
            const modal = document.getElementById('confirmationModal');
            if (event.target === modal) {
                fermerModal();
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            const container = document.querySelector('.paiement-container');
            container.style.opacity = '0';
            container.style.transform = 'translateY(20px)';
            setTimeout(() => {
                container.style.transition = 'all 0.6s ease';
                container.style.opacity = '1';
                container.style.transform = 'translateY(0)';
            }, 100);
        });
    </script>
</body>
</html>