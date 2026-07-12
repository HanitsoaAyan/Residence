<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="/Css/Home.css">
        <link rel="stylesheet" href="/Css/Reserver.css">
        <title>Réservation — Résidence</title>
    </head>
    <body>
        <?php require_once dirname(dirname(__FILE__)) . '/Partials/Navbar.php'; ?>

        <main class="reservation-page">

            <?php if ($erreur): ?>
                <div class="erreur" id="alert-box"><?= htmlspecialchars($erreur) ?></div>
            <?php endif; ?>

            <?php if ($succes): ?>
                <div class="succes" id="alert-box"><?= htmlspecialchars($succes) ?></div>
            <?php endif; ?>

            <!-- Les 3 cartes -->
            <div class="resa-choices" id="choices">
                <div class="resa-title">
                    <span class="badge">Réservation</span>
                    <h1>Que souhaitez-vous réserver ?</h1>
                </div>

                <div class="resa-cards">
                    <div class="resa-card" onclick="showForm('logement')">
                        <div class="resa-card-img">
                            <img src="/img/Logement.jpg" alt="Logement">
                        </div>
                        <div class="resa-card-body">
                            <h2>Logement</h2>
                            <p>Réservez une chambre ou un appartement.</p>
                            <span class="resa-link">Réserver un logement →</span>
                        </div>
                    </div>

                    <div class="resa-card" onclick="showForm('service')">
                        <div class="resa-card-img">
                            <img src="/img/Service.jpg" alt="Service">
                        </div>
                        <div class="resa-card-body">
                            <h2>Service</h2>
                            <p>Ajoutez un service pour améliorer votre séjour.</p>
                            <span class="resa-link">Réserver un service →</span>
                        </div>
                    </div>

                    <div class="resa-card" onclick="showForm('both')">
                        <div class="resa-card-img">
                            <img src="/img/Deux.jpg" alt="Les deux">
                        </div>
                        <div class="resa-card-body">
                            <h2>Les deux</h2>
                            <p>Réservez un logement et un service ensemble.</p>
                            <span class="resa-link">Réserver les deux →</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Formulaire Logement -->
            <div class="resa-form-wrap hidden" id="form-logement">
                <button class="resa-back" onclick="showChoices()">← Retour</button>
                <h2>Réserver un Logement</h2>
                <form method="POST" action="/reserver" class="resa-form">
                    <input type="hidden" name="type" value="logement">

                    <div class="form-group">
                        <label>Choisir un logement</label>
                        <select name="id_logement" required>
                            <option value="">— Sélectionner —</option>
                            <?php foreach ($logements as $l): ?>
                                <option value="<?= $l['Id_logement'] ?>">
                                    <?= htmlspecialchars($l['Type_logement']) ?> — N° <?= htmlspecialchars($l['Numero']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Type de séjour</label>
                            <select name="sejour" id="sejour-logement" required onchange="updateDates('logement')">
                                <option value="">— Sélectionner —</option>
                                <option value="jour">Par jour</option>
                                <option value="semaine">Par semaine</option>
                                <option value="mois">Par mois</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Nombre de <span id="label-sejour-logement">séjour(s)</span></label>
                            <input type="number" name="nombre_sejour" id="nombre-sejour-logement"
                                   min="1" max="30" value="1" required onchange="updateDates('logement')">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Date d'arrivée</label>
                            <input type="date" name="date_arrivee" id="arrivee-logement"
                                   min="<?= date('Y-m-d') ?>" required onchange="computeDepart('logement')">
                        </div>
                        <div class="form-group">
                            <label>Date de départ <small>(calculée automatiquement)</small></label>
                            <input type="date" name="date_depart" id="depart-logement" readonly>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Nombre de personnes</label>
                        <input type="number" name="nombre_client" min="1" max="20" value="1" required>
                    </div>

                    <button type="submit" class="btn-primary">Confirmer la réservation</button>
                </form>
            </div>

            <!-- Formulaire Service -->
            <div class="resa-form-wrap hidden" id="form-service">
                <button class="resa-back" onclick="showChoices()">← Retour</button>
                <h2>Réserver un Service</h2>
                <form method="POST" action="/reserver" class="resa-form">
                    <input type="hidden" name="type" value="service">

                    <div class="form-group">
                        <label>Choisir les services</label>
                        <?php foreach ($services as $s): ?>
                            <div class="service-item">
                                <input type="checkbox"
                                       name="services[]"
                                       value="<?= $s['Id_service'] ?>"
                                       id="service-<?= $s['Id_service'] ?>"
                                       onchange="toggleQuantite(this, 'qty-s-<?= $s['Id_service'] ?>')">
                                <label for="service-<?= $s['Id_service'] ?>">
                                    <?= htmlspecialchars($s['Nom']) ?>
                                    — <?= number_format($s['Prix'], 0, ',', ' ') ?> Ar
                                    — <?= date('H:i', strtotime($s['Heure_service'])) ?>
                                </label>
                                <input type="number"
                                       name="quantites[<?= $s['Id_service'] ?>]"
                                       id="qty-s-<?= $s['Id_service'] ?>"
                                       min="1" max="10" value="1"
                                       placeholder="Qté"
                                       style="display:none">
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="form-group">
                        <label>Date du service</label>
                        <input type="date" name="date_service" min="<?= date('Y-m-d') ?>" required>
                    </div>

                    <button type="submit" class="btn-primary">Confirmer la réservation</button>
                </form>
            </div>

            <!-- Formulaire Both -->
            <div class="resa-form-wrap hidden" id="form-both">
                <button class="resa-back" onclick="showChoices()">← Retour</button>
                <h2>Réserver Logement + Service</h2>
                <form method="POST" action="/reserver" class="resa-form">
                    <input type="hidden" name="type" value="both">

                    <div class="form-section-label">Logement</div>
                    <div class="form-group">
                        <label>Choisir un logement</label>
                        <select name="id_logement" required>
                            <option value="">— Sélectionner —</option>
                            <?php foreach ($logements as $l): ?>
                                <option value="<?= $l['Id_logement'] ?>"> 
                                    <?= htmlspecialchars($l['Type_logement']) ?> — N° <?= htmlspecialchars($l['Numero']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Type de séjour</label>
                            <select name="sejour" id="sejour-both" required onchange="updateDates('both')">
                                <option value="">— Sélectionner —</option>
                                <option value="jour">Par jour</option>
                                <option value="semaine">Par semaine</option>
                                <option value="mois">Par mois</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Nombre de <span id="label-sejour-both">séjour(s)</span></label>
                            <input type="number" name="nombre_sejour" id="nombre-sejour-both"
                                   min="1" max="30" value="1" required onchange="updateDates('both')">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Date d'arrivée</label>
                            <input type="date" name="date_arrivee" id="arrivee-both"
                                   min="<?= date('Y-m-d') ?>" required onchange="computeDepart('both')">
                        </div>
                        <div class="form-group">
                            <label>Date de départ <small>(calculée automatiquement)</small></label>
                            <input type="date" name="date_depart" id="depart-both" readonly>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Nombre de personnes</label>
                        <input type="number" name="nombre_client" min="1" max="20" value="1" required>
                    </div>

                    <div class="form-section-label" style="margin-top:24px">Service</div>
                    <div class="form-group">
                        <label>Choisir les services</label>
                        <?php foreach ($services as $s): ?>
                            <div class="service-item">
                                <input type="checkbox"
                                       name="services[]"
                                       value="<?= $s['Id_service'] ?>"
                                       id="both-service-<?= $s['Id_service'] ?>"
                                       onchange="toggleQuantite(this, 'qty-b-<?= $s['Id_service'] ?>')">
                                <label for="both-service-<?= $s['Id_service'] ?>">
                                    <?= htmlspecialchars($s['Nom']) ?>
                                    — <?= number_format($s['Prix'], 0, ',', ' ') ?> Ar
                                    — <?= date('H:i', strtotime($s['Heure_service'])) ?>
                                </label>
                                <input type="number"
                                       name="quantites[<?= $s['Id_service'] ?>]"
                                       id="qty-b-<?= $s['Id_service'] ?>"
                                       min="1" max="10" value="1"
                                       placeholder="Qté"
                                       style="display:none">
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="form-group">
                        <label>Date du service</label>
                        <input type="date" name="date_service" min="<?= date('Y-m-d') ?>" required>
                    </div>

                    <button type="submit" class="btn-primary">Confirmer la réservation</button>
                </form>
            </div>

        </main>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const alertBox = document.getElementById('alert-box');
                if (alertBox) {
                    const isErreur = alertBox.classList.contains('erreur');
                    const duree = isErreur ? 2000 : 15000; // 2s erreur, 15s succès
                    setTimeout(() => {
                        alertBox.classList.add('fade-out');
                        setTimeout(() => alertBox.remove(), 400);
                    }, duree);
                }
            });

            function toggleQuantite(checkbox, qtyId) {
                const qty = document.getElementById(qtyId);
                if (checkbox.checked) {
                    qty.style.display = 'block';
                } else {
                    qty.style.display = 'none';
                    qty.value = 1;
                }
            }

            function updateDates(form) {
                const sejour = document.getElementById('sejour-' + form).value;
                const label  = document.getElementById('label-sejour-' + form);
                const labels = { jour: 'jour(s)', semaine: 'semaine(s)', mois: 'mois' };
                label.textContent = labels[sejour] || 'séjour(s)';
                computeDepart(form);
            }

            function computeDepart(form) {
                const sejour  = document.getElementById('sejour-' + form).value;
                const nombre  = parseInt(document.getElementById('nombre-sejour-' + form).value) || 1;
                const arrivee = document.getElementById('arrivee-' + form).value;
                const depart  = document.getElementById('depart-' + form);

                if (!sejour || !arrivee) return;

                const date = new Date(arrivee);
                if (sejour === 'jour')    date.setDate(date.getDate() + nombre);
                if (sejour === 'semaine') date.setDate(date.getDate() + nombre * 7);
                if (sejour === 'mois')    date.setMonth(date.getMonth() + nombre);

                depart.value = date.toISOString().split('T')[0];
            }

            function showForm(type) {
                document.getElementById('choices').classList.add('hidden');
                document.getElementById('form-logement').classList.add('hidden');
                document.getElementById('form-service').classList.add('hidden');
                document.getElementById('form-both').classList.add('hidden');
                document.getElementById('form-' + type).classList.remove('hidden');
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }

            function showChoices() {
                document.getElementById('form-logement').classList.add('hidden');
                document.getElementById('form-service').classList.add('hidden');
                document.getElementById('form-both').classList.add('hidden');
                document.getElementById('choices').classList.remove('hidden');
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
            
        </script>
    </body>
</html>