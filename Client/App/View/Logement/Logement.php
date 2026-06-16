<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="/Css/Logement.css">
        <title>Logement - Résidence</title>
    </head>
    <body>
        <?php require_once dirname(dirname(__FILE__)) . '/Partials/Navbar.php'; ?>
        <main>
            <div class="filter-bar">
                <button class="filter-btn active" onclick="filter('all', this)">All</button>
                <button class="filter-btn" onclick="filter('Pensionnat', this)">Boarding school</button>
                <button class="filter-btn" onclick="filter('Maison', this)">Home</button>
                <button class="filter-btn" onclick="filter('Maison de vacances', this)">Vacation Home</button>
            </div>

            <div class="grid" id="grid">
                <?php foreach ($logement as $l) : 
                    $type   = $l['Type_logement'];
                    $statut = $l['Statut'];
                    $isPens = ($type === 'Pensionnat');

                    $imgMap = [
                        'Pensionnat'         => 'img/pensionnat.jpg',
                        'Maison'             => 'img/Maison.jpg',
                        'Maison de vacances' => 'img/Maison_vacance.jpg',
                    ];
                    $imgSrc = $imgMap[$type] ?? 'img/default.jpg';
                ?>
                <div class="<?= $isPens ? 'pensionnat-center' : 'card-wrapper' ?>" data-type="<?= htmlspecialchars($type) ?>">
                    <div class="card">

                        <!-- Photo -->
                        <div class="card-img <?= strtolower(str_replace(' ', '-', $type)) ?>">
                            <img src="<?= $imgSrc ?>" alt="<?= htmlspecialchars($type) ?>">
                        </div>

                        <div class="card-body">
                            <div class="card-type"><?= htmlspecialchars($type) ?></div>
                            <div class="card-numero"><?= htmlspecialchars($l['Numero']) ?></div>

                            <div class="card-row">
                                <span>Superficie</span>
                                <span><?= $l['Superficie'] ?> m²</span>
                            </div>
                            <div class="card-row">
                                <span>Capacité</span>
                                <span><?= $l['Capacite_max'] ?> pers.</span>
                            </div>

                            <!-- Filles / Garçons uniquement pour le Pensionnat -->
                            <?php if ($isPens) : ?>
                            <div class="genre-row">
                                <span class="genre-tag genre-f">Filles : <?= $l['Capacite_fille'] ?></span>
                                <span class="genre-tag genre-g">Garçons : <?= $l['Capacite_garcon'] ?></span>
                            </div>
                            <?php endif; ?>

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
                                    <?php if ($l['Prix_jour'])    echo '<span class="prix-tag">' . number_format($l['Prix_jour'],    0, ',', ' ') . ' Ar / j</span>'; ?>
                                    <?php if ($l['Prix_semaine']) echo '<span class="prix-tag">' . number_format($l['Prix_semaine'], 0, ',', ' ') . ' Ar / sem</span>'; ?>
                                    <?php if ($l['Prix_mois'])    echo '<span class="prix-tag">' . number_format($l['Prix_mois'],    0, ',', ' ') . ' Ar / mois</span>'; ?>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

        </main>

        <script>
        function filter(type, btn) {
            document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            document.querySelectorAll('#grid > [data-type]').forEach(el => 
            {
                if (type === 'all' || el.dataset.type === type) 
                {
                    el.classList.remove('hidden');
                } 
                else 
                {
                    el.classList.add('hidden');
                }
            });
        }
        </script>
    </body>
</html>