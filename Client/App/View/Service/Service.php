<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="/Css/Logement.css">
        <title>Service - Résidence</title>
    </head>
    <body>
        <?php require_once dirname(dirname(__FILE__)) . '/Partials/Navbar.php'; ?>
        <main>

            <div class="grid" id="grid">
                <?php foreach ($service as $s) : 
                    $statut = $s['Statut'];

                    $imgMap = [
                        'Petit déjeuner' => 'img/breakfast.jpg',
                        'Déjeuner'       => 'img/dejeuner.jpg',
                        'Dîner'          => 'img/diner.jpg',
                        'Blanchisserie'  => 'img/blanchisserie.jpg',
                        'Nettoyage'      => 'img/nettoyage.jpg',
                        'Piscine'        => 'img/piscine.jpg',
                        'Basket'         => 'img/basket.jpg',
                    ];
                    $imgSrc = $imgMap[$s['Nom']] ?? '/Public/img/default.jpg';
                ?>
                <div class="card-wrapper">
                    <div class="card">

                        <!-- Photo -->
                        <div class="card-img">
                            <img src="<?= $imgSrc ?>" alt="<?= htmlspecialchars($s['Nom']) ?>">
                        </div>

                        <div class="card-body">
                            <div class="card-type">Service</div>
                            <div class="card-numero"><?= htmlspecialchars($s['Nom']) ?></div>

                            <div class="card-row">
                                <span>Heure</span>
                                <span><?= htmlspecialchars($s['Heure_service']) ?></span>
                            </div>

                            <div class="card-row">
                                <span>Statut</span>
                                <span>
                                    <span class="statut <?= $statut === 'Disponible' ? 'dispo' : 'occupe' ?>">
                                        <?= htmlspecialchars($statut) ?>
                                    </span>
                                </span>
                            </div>

                            <!-- Prix -->
                            <div class="prix-block">
                                <div class="prix-label">Prix</div>
                                <div class="prix-row">
                                    <span class="prix-tag">
                                        <?= number_format($s['Prix'], 0, ',', ' ') ?> Ar
                                    </span>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

        </main>
    </body>
</html>