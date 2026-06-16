<!DOCTYPE html>
<html lang="en">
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

            <?php if (isset($erreur) && $erreur): ?>
                <div class="erreur"><?= htmlspecialchars($erreur) ?></div>
            <?php endif; ?>

            <?php if (isset($succes) && $succes): ?>
                <div class="succes"><?= htmlspecialchars($succes) ?></div>
            <?php endif; ?>

            <!-- Les 3 cartes -->
            <div class="resa-choices" id="choices">
                <div class="resa-title">
                    <span class="badge">Reservation</span>
                    <h1>What would you like to book?</h1>
                </div>

                <div class="resa-cards">
                    <div class="resa-card" onclick="showForm('logement')">
                        <div class="resa-card-img">
                            <img src="/img/Logement.jpg" alt="Logement">
                        </div>
                        <div class="resa-card-body">
                            <h2>Logement</h2>
                            <p>Book a room or apartment for your stay.</p>
                            <span class="resa-link">Reserve a logement →</span>
                        </div>
                    </div>

                    <div class="resa-card" onclick="showForm('service')">
                        <div class="resa-card-img">
                            <img src="/img/Service.jpg" alt="Service">
                        </div>
                        <div class="resa-card-body">
                            <h2>Service</h2>
                            <p>Add a service to enhance your experience.</p>
                            <span class="resa-link">Reserve a service →</span>
                        </div>
                    </div>

                    <div class="resa-card" onclick="showForm('both')">
                        <div class="resa-card-img">
                            <img src="/img/Deux.jpg" alt="Les deux">
                        </div>
                        <div class="resa-card-body">
                            <h2>Both</h2>
                            <p>Book a logement and a service together.</p>
                            <span class="resa-link">Reserve both →</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Formulaire Logement -->
            <div class="resa-form-wrap hidden" id="form-logement">
                <button class="resa-back" onclick="showChoices()">← Back</button>
                <h2>Book a Logement</h2>
                <form method="POST" action="/reservation" class="resa-form">
                    <input type="hidden" name="type" value="logement">

                    <div class="form-group">
                        <label>Choose a logement</label>
                        <select name="id_logement" required>
                            <option value="">— Select —</option>
                            <?php foreach ($logements as $l): ?>
                                <option value="<?= $l['Id_logement'] ?>">
                                    <?= htmlspecialchars($l['Type_logement']) ?>
                                    — <?= htmlspecialchars($l['Numero']) ?>
                                    — Max <?= $l['Capacite_max'] ?> pers.
                                    <?php if ($l['Prix_jour']): ?>
                                        — <?= number_format($l['Prix_jour'], 0, ',', ' ') ?> Ar/jour
                                    <?php elseif ($l['Prix_mois']): ?>
                                        — <?= number_format($l['Prix_mois'], 0, ',', ' ') ?> Ar/mois
                                    <?php endif; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Arrival date</label>
                            <input type="date" name="date_arrivee" min="<?= date('Y-m-d') ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Departure date</label>
                            <input type="date" name="date_depart" min="<?= date('Y-m-d', strtotime('+1 day')) ?>" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Number of guests</label>
                        <input type="number" name="nombre_client" min="1" max="20" value="1" required>
                    </div>

                    <button type="submit" class="btn-primary">Confirm reservation</button>
                </form>
            </div>

            <!-- Formulaire Service -->
            <div class="resa-form-wrap hidden" id="form-service">
                <button class="resa-back" onclick="showChoices()">← Back</button>
                <h2>Book a Service</h2>
                <form method="POST" action="/reservation/service" class="resa-form">
                    <input type="hidden" name="type" value="service">
                    <div class="form-group">
                        <label>Service</label>
                        <select name="id_service" required>
                            <option value="">— Select —</option>
                            <option value="1">Breakfast — 25 000 Ar</option>
                            <option value="2">Airport transfer — 80 000 Ar</option>
                            <option value="3">Spa — 60 000 Ar</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Date</label>
                        <input type="date" name="date_service" required>
                    </div>
                    <div class="form-group">
                        <label>Quantity</label>
                        <input type="number" name="quantite" min="1" max="10" value="1" required>
                    </div>
                    <button type="submit" class="btn-primary">Confirm reservation</button>
                </form>
            </div>

            <!-- Formulaire Both -->
            <div class="resa-form-wrap hidden" id="form-both">
                <button class="resa-back" onclick="showChoices()">← Back</button>
                <h2>Book Logement + Service</h2>
                <form method="POST" action="/reservation/both" class="resa-form">
                    <input type="hidden" name="type" value="both">

                    <div class="form-section-label">Logement</div>
                    <div class="form-group">
                        <label>Choose a logement</label>
                        <select name="id_logement" required>
                            <option value="">— Select —</option>
                            <?php foreach ($logements as $l): ?>
                                <option value="<?= $l['Id_logement'] ?>">
                                    <?= htmlspecialchars($l['Type_logement']) ?>
                                    — <?= htmlspecialchars($l['Numero']) ?>
                                    — Max <?= $l['Capacite_max'] ?> pers.
                                    <?php if ($l['Prix_jour']): ?>
                                        — <?= number_format($l['Prix_jour'], 0, ',', ' ') ?> Ar/jour
                                    <?php elseif ($l['Prix_mois']): ?>
                                        — <?= number_format($l['Prix_mois'], 0, ',', ' ') ?> Ar/mois
                                    <?php endif; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Arrival date</label>
                            <input type="date" name="date_arrivee" min="<?= date('Y-m-d') ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Departure date</label>
                            <input type="date" name="date_depart" min="<?= date('Y-m-d', strtotime('+1 day')) ?>" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Number of guests</label>
                        <input type="number" name="nombre_client" min="1" max="20" value="1" required>
                    </div>

                    <div class="form-section-label" style="margin-top:24px">Service</div>
                    <div class="form-group">
                        <label>Service</label>
                        <select name="id_service" required>
                            <option value="">— Select —</option>
                            <option value="1">Breakfast — 25 000 Ar</option>
                            <option value="2">Airport transfer — 80 000 Ar</option>
                            <option value="3">Spa — 60 000 Ar</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Service date</label>
                        <input type="date" name="date_service" required>
                    </div>
                    <div class="form-group">
                        <label>Quantity</label>
                        <input type="number" name="quantite" min="1" max="10" value="1" required>
                    </div>

                    <button type="submit" class="btn-primary">Confirm reservation</button>
                </form>
            </div>

        </main>

        <script>
            function showForm(type)
            {
                document.getElementById('choices').classList.add('hidden');
                document.getElementById('form-logement').classList.add('hidden');
                document.getElementById('form-service').classList.add('hidden');
                document.getElementById('form-both').classList.add('hidden');
                document.getElementById('form-' + type).classList.remove('hidden');
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }

            function showChoices()
            {
                document.getElementById('form-logement').classList.add('hidden');
                document.getElementById('form-service').classList.add('hidden');
                document.getElementById('form-both').classList.add('hidden');
                document.getElementById('choices').classList.remove('hidden');
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
        </script>
    </body>
</html>