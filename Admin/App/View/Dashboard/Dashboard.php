<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Administration</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="/Css/Admin.css">
</head>
<body>
    <?php require_once __DIR__ . '/../Partials/Navbar.php'; ?>

    <main class="main-content">
        <div class="page-header">
            <h1>Tableau de bord</h1>
            <p>Bienvenue, <?= htmlspecialchars($user['Prenom'] . ' ' . $user['Nom']) ?></p>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-users"></i></div>
                <div class="stat-info">
                    <span class="stat-number"><?= $stats['total_users'] ?></span>
                    <span class="stat-label">Utilisateurs</span>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-home"></i></div>
                <div class="stat-info">
                    <span class="stat-number"><?= $stats['total_logements'] ?></span>
                    <span class="stat-label">Logements</span>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-concierge-bell"></i></div>
                <div class="stat-info">
                    <span class="stat-number"><?= $stats['total_services'] ?></span>
                    <span class="stat-label">Services</span>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-calendar-check"></i></div>
                <div class="stat-info">
                    <span class="stat-number"><?= $stats['total_reservations'] ?></span>
                    <span class="stat-label">Reservations</span>
                </div>
            </div>
        </div>

        <div class="dashboard-two-col">
            <div class="dashboard-col">
                <div class="card">
                    <h3><i class="fas fa-chart-pie"></i> Utilisateurs par role</h3>
                    <div class="user-stats">
                        <?php foreach ($stats['users_by_section'] as $section): ?>
                            <div class="user-stat-item">
                                <span class="user-section"><?= ucfirst($section['Section']) ?></span>
                                <span class="user-count"><?= $section['total'] ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="card">
                    <h3><i class="fas fa-home"></i> Statut des logements</h3>
                    <div class="logement-stats">
                        <div class="logement-stat-item">
                            <span>Disponible</span>
                            <span class="logement-count"><?= $stats['logement_stats']['disponible'] ?? 0 ?></span>
                        </div>
                        <div class="logement-stat-item">
                            <span>Occupe</span>
                            <span class="logement-count"><?= $stats['logement_stats']['occupe'] ?? 0 ?></span>
                        </div>
                        <div class="logement-stat-item">
                            <span>Total</span>
                            <span class="logement-count"><?= $stats['logement_stats']['total'] ?? 0 ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="dashboard-col">
                <div class="card">
                    <h3><i class="fas fa-calendar-check"></i> Statut des reservations</h3>
                    <div class="reservation-stats">
                        <div class="reservation-stat-item">
                            <span>En attente</span>
                            <span class="reservation-count"><?= $stats['reservation_stats']['en_attente'] ?? 0 ?></span>
                        </div>
                        <div class="reservation-stat-item">
                            <span>Confirmee</span>
                            <span class="reservation-count"><?= $stats['reservation_stats']['confirmee'] ?? 0 ?></span>
                        </div>
                        <div class="reservation-stat-item">
                            <span>Refusee</span>
                            <span class="reservation-count"><?= $stats['reservation_stats']['refusee'] ?? 0 ?></span>
                        </div>
                        <div class="reservation-stat-item">
                            <span>Annulee</span>
                            <span class="reservation-count"><?= $stats['reservation_stats']['annulee'] ?? 0 ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card full-width">
            <h3><i class="fas fa-list-ul"></i> Dernieres reservations</h3>
            <?php if (!empty($stats['recent_reservations'])): ?>
                <table class="table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Client</th>
                            <th>Logement</th>
                            <th>Date</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($stats['recent_reservations'] as $r): ?>
                            <tr>
                                <td>#<?= $r['Id_reservation'] ?></td>
                                <td><?= htmlspecialchars($r['Prenom'] . ' ' . $r['Nom']) ?></td>
                                <td><?= htmlspecialchars($r['Logement_numero'] ?? 'Service') ?></td>
                                <td><?= date('d/m/Y', strtotime($r['Date_reservation'])) ?></td>
                                <td>
                                    <span class="status-badge status-<?= strtolower($r['Statut']) ?>">
                                        <?= ucfirst($r['Statut']) ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p class="empty-state">Aucune reservation recente</p>
            <?php endif; ?>
        </div>
        <!-- Dans App/View/Dashboard/Dashboard.php, ajouter avant le dernier tableau -->

        <!-- Section Pointages -->
        <div class="card full-width">
            <h3><i class="fas fa-clock"></i> Pointages du jour</h3>
            <div class="pointage-stats">
                <div class="pointage-stat-item">
                    <span>Arrivés aujourd'hui</span>
                    <span class="pointage-count"><?= $stats['pointage_stats']['today'] ?? 0 ?></span>
                </div>
                <div class="pointage-stat-item">
                    <span>En cours</span>
                    <span class="pointage-count" style="color: #f1c40f;"><?= $stats['pointage_stats']['en_cours'] ?? 0 ?></span>
                </div>
                <div class="pointage-stat-item">
                    <span>Terminés</span>
                    <span class="pointage-count" style="color: #2ecc71;"><?= $stats['pointage_stats']['termine'] ?? 0 ?></span>
                </div>
            </div>
        </div>

        <!-- Derniers pointages -->
        <div class="card full-width">
            <h3><i class="fas fa-list-ul"></i> Derniers pointages</h3>
            <?php if (!empty($stats['recent_pointages'])): ?>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Employé</th>
                            <th>Poste</th>
                            <th>Date</th>
                            <th>Arrivée</th>
                            <th>Départ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($stats['recent_pointages'] as $p): ?>
                            <tr>
                                <td><?= htmlspecialchars($p['Prenom'] . ' ' . $p['Nom']) ?></td>
                                <td><?= htmlspecialchars($p['Poste']) ?></td>
                                <td><?= date('d/m/Y', strtotime($p['Date'])) ?></td>
                                <td><?= date('H:i', strtotime($p['Heure_arrivee'])) ?></td>
                                <td>
                                    <?php if ($p['Heure_depart']): ?>
                                        <?= date('H:i', strtotime($p['Heure_depart'])) ?>
                                    <?php else: ?>
                                        <span style="color: #f1c40f;">En cours</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p class="empty-state">Aucun pointage récent</p>
            <?php endif; ?>
        </div>

        <!-- Employés avec dernier pointage -->
        <div class="card full-width">
            <h3><i class="fas fa-users"></i> Employés - Dernier pointage</h3>
            <?php if (!empty($stats['employes_pointage'])): ?>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Employé</th>
                            <th>Poste</th>
                            <th>Salaire</th>
                            <th>Dernier pointage</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($stats['employes_pointage'] as $e): ?>
                            <tr>
                                <td><?= htmlspecialchars($e['Prenom'] . ' ' . $e['Nom']) ?></td>
                                <td><?= htmlspecialchars($e['Poste']) ?></td>
                                <td><?= number_format($e['Salaire'], 0, ',', ' ') ?> Ar</td>
                                <td>
                                    <?php if ($e['Dernier_pointage']): ?>
                                        <?= date('d/m/Y', strtotime($e['Dernier_pointage'])) ?>
                                        <?= date('H:i', strtotime($e['Heure_arrivee'])) ?>
                                    <?php else: ?>
                                        <span style="color: rgba(255,255,255,0.3);">Aucun pointage</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($e['Dernier_pointage'] && !$e['Heure_depart']): ?>
                                        <span class="status-badge status-en_attente">En cours</span>
                                    <?php elseif ($e['Dernier_pointage']): ?>
                                        <span class="status-badge status-confirmee">Terminé</span>
                                    <?php else: ?>
                                        <span class="status-badge status-annulee">Non pointé</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p class="empty-state">Aucun employé trouvé</p>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>