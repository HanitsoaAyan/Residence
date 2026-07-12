<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="/Css/Dashboard.css">
        <title>Tableau de bord — Directeur</title>
    </head>
    <body>
        <?php require_once dirname(dirname(__FILE__)) . '/Partials/Navbar.php'; ?>

        <main class="dir-main">

            <h1 class="dir-title">Vue d'ensemble</h1>

            <!-- Cartes stats -->
            <div class="stats-grid">
                <div class="stat-card">
                    <span class="stat-label">Revenu total</span>
                    <span class="stat-value"><?= number_format($stats['revenu_total'], 0, ',', ' ') ?> Ar</span>
                </div>
                <div class="stat-card">
                    <span class="stat-label">Revenu ce mois</span>
                    <span class="stat-value"><?= number_format($stats['revenu_mois'], 0, ',', ' ') ?> Ar</span>
                </div>
                <div class="stat-card">
                    <span class="stat-label">Taux d'occupation</span>
                    <span class="stat-value"><?= $stats['taux_occupation'] ?>%</span>
                    <span class="stat-sub"><?= $stats['logements_occupes'] ?> / <?= $stats['logements_total'] ?> logements</span>
                </div>
                <div class="stat-card">
                    <span class="stat-label">Réservations totales</span>
                    <span class="stat-value"><?= $stats['reservations_total'] ?></span>
                </div>
                <div class="stat-card stat-card-alert">
                    <span class="stat-label">En attente de validation</span>
                    <span class="stat-value"><?= $stats['reservations_en_attente'] ?></span>
                </div>
                <div class="stat-card">
                    <span class="stat-label">Clients</span>
                    <span class="stat-value"><?= $stats['clients_total'] ?></span>
                </div>
                <div class="stat-card">
                    <span class="stat-label">Employés</span>
                    <span class="stat-value"><?= $stats['employes_total'] ?></span>
                </div>
            </div>

            <!-- Réservations par statut -->
            <div class="dir-section">
                <h2>Réservations par statut</h2>
                <div class="statut-bars">
                    <?php foreach ($stats['reservations_par_statut'] as $s): ?>
                        <div class="statut-bar-item">
                            <span class="statut-bar-label"><?= htmlspecialchars($s['Statut']) ?></span>
                            <span class="statut-bar-count"><?= $s['nb'] ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="dir-grid-two">

                <!-- Réservations récentes -->
                <div class="dir-section">
                    <h2>Réservations récentes</h2>
                    <table class="dir-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Client</th>
                                <th>Logement</th>
                                <th>Statut</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($reservations as $r): ?>
                                <tr>
                                    <td>#<?= $r['Id_reservation'] ?></td>
                                    <td><?= htmlspecialchars($r['Prenom'] . ' ' . $r['Nom']) ?></td>
                                    <td>
                                        <?= $r['Type_logement']
                                            ? htmlspecialchars($r['Type_logement'] . ' — ' . $r['Numero'])
                                            : 'Service uniquement' ?>
                                    </td>
                                    <td>
                                        <span class="dir-badge dir-badge-<?= strtolower(str_replace(['é',' '],['e','-'], $r['Statut'])) ?>">
                                            <?= htmlspecialchars($r['Statut']) ?>
                                        </span>
                                    </td>
                                    <td><?= date('d/m/Y', strtotime($r['Date_reservation'])) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Employés -->
                <div class="dir-section">
                    <h2>Employés</h2>
                    <table class="dir-table">
                        <thead>
                            <tr>
                                <th>Nom</th>
                                <th>Poste</th>
                                <th>Salaire</th>
                                <th>Dernier pointage</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($employes as $e): ?>
                                <tr>
                                    <td><?= htmlspecialchars($e['Prenom'] . ' ' . $e['Nom']) ?></td>
                                    <td><?= htmlspecialchars($e['Poste']) ?></td>
                                    <td><?= number_format($e['Salaire'], 0, ',', ' ') ?> Ar</td>
                                    <td>
                                        <?php if ($e['Dernier_pointage_date']): ?>
                                            <?= date('d/m/Y', strtotime($e['Dernier_pointage_date'])) ?>
                                            <br>
                                            <span class="dir-time">
                                                <?= $e['Derniere_arrivee'] ? substr($e['Derniere_arrivee'], 0, 5) : '—' ?>
                                                →
                                                <?= $e['Dernier_depart'] ? substr($e['Dernier_depart'], 0, 5) : '—' ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="dir-time">Aucun pointage</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </body>
</html>