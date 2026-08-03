<?php
    $total = is_array($reservations) ? count($reservations) : 0;

    $en_attente = is_array($reservations) ? array_filter($reservations, function($r)
    { 
        return isset($r['Statut']) && strtolower($r['Statut']) === 'en attente'; 
    }) : [];
    $confirmees = is_array($reservations) ? array_filter($reservations, function($r) { 
        return isset($r['Statut']) && strtolower($r['Statut']) === 'confirmée'; 
    }) : [];
    $refusees = is_array($reservations) ? array_filter($reservations, function($r) { 
        return isset($r['Statut']) && strtolower($r['Statut']) === 'refusée'; 
    }) : [];
    $annulees = is_array($reservations) ? array_filter($reservations, function($r) { 
        return isset($r['Statut']) && strtolower($r['Statut']) === 'annulée'; 
    }) : [];
    $services = is_array($reservations) ? array_filter($reservations, function($r) { 
        return empty($r['Id_logement']); 
    }) : [];
?>
<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>The Avotra Residence — Réservations</title>
        
        <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
        <link rel="stylesheet" href="/Css/Reservation.css">
    </head>
    <body>
        <?php require_once APP_ROOT . '/App/View/Partials/Navbar.php'; ?>
        
        <main class="main-content">
            <!-- Header -->
            <div class="page-header">
                <h1>
                    <i class="fas fa-calendar-check"></i>
                    Gestion des Réservations
                </h1>
                <p class="subtitle">
                    Consultez, acceptez ou refusez les demandes de réservation (logements et services)
                </p>
            </div>

            <!-- Stats Réservations -->
            <div class="reservation-stats">
                <div class="stat-card">
                    <span class="stat-icon"><i class="fas fa-calendar-check"></i></span>
                    <h3><?= $total ?></h3>
                    <p>Total</p>
                </div>
                <div class="stat-card">
                    <span class="stat-icon"><i class="fas fa-clock"></i></span>
                    <h3><?= count($en_attente) ?></h3>
                    <p>En attente</p>
                </div>
                <div class="stat-card">
                    <span class="stat-icon"><i class="fas fa-check-circle"></i></span>
                    <h3><?= count($confirmees) ?></h3>
                    <p>Confirmées</p>
                </div>
                <div class="stat-card">
                    <span class="stat-icon"><i class="fas fa-concierge-bell"></i></span>
                    <h3><?= count($services) ?></h3>
                    <p>Services</p>
                </div>
            </div>

            <!-- Tableau des réservations -->
            <div class="reservations-table">
                <div class="table-header">
                    <h3>
                        <i class="fas fa-list-ul"></i>
                        Toutes les réservations
                    </h3>
                    <span class="badge-count">
                        <i class="fas fa-sync-alt"></i> 
                        <?= $total ?> réservation(s)
                    </span>
                </div>
                
                <div id="messageContainer"></div>
                
                <?php if (!empty($reservations) && is_array($reservations)): ?>
                    <div class="table-wrapper">
                        <table>
                            <thead>
                                <tr>
                                    <th>#ID</th>
                                    <th>Client</th>
                                    <th>Type</th>
                                    <th>Détails</th>
                                    <th>Date</th>
                                    <th>Statut</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($reservations as $reservation): ?>
                                    <tr id="reservation-<?= $reservation['Id_reservation'] ?>">
                                        <td><strong>#<?= htmlspecialchars($reservation['Id_reservation']) ?></strong></td>
                                        <td class="client-name">
                                            <i class="fas fa-user"></i>
                                            <?= htmlspecialchars(($reservation['Prenom'] ?? '') . ' ' . ($reservation['Nom'] ?? '')) ?>
                                            <br>
                                            <small style="color: rgba(255,255,255,0.4); font-size: 0.7rem;">
                                                <?= htmlspecialchars($reservation['Email'] ?? '') ?>
                                            </small>
                                        </td>
                                        <td>
                                            <?php if ($reservation['Id_logement']): ?>
                                                <span class="type-badge type-logement">
                                                    <i class="fas fa-home"></i> Logement
                                                </span>
                                            <?php else: ?>
                                                <span class="type-badge type-service">
                                                    <i class="fas fa-concierge-bell"></i> Service
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($reservation['Id_logement']): ?>
                                                <div class="room-info">
                                                    <span class="room-number">#<?= htmlspecialchars($reservation['Logement_numero'] ?? 'N/A') ?></span>
                                                    <span class="room-type"><?= htmlspecialchars($reservation['Type_logement'] ?? '') ?></span>
                                                    <br>
                                                    <small style="color: rgba(255,255,255,0.3); font-size: 0.65rem;">
                                                        <?= htmlspecialchars($reservation['Nombre_client'] ?? 1) ?> pers.
                                                    </small>
                                                </div>
                                            <?php else: ?>
                                                <span style="color: rgba(255,255,255,0.5); font-size: 0.85rem;">
                                                    <i class="fas fa-calendar-alt"></i> Service uniquement
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($reservation['Date_arrivee'] && $reservation['Date_depart']): ?>
                                                <span style="color: rgba(255,255,255,0.7); font-size: 0.8rem;">
                                                    <i class="fas fa-calendar-plus"></i> <?= date('d/m/Y', strtotime($reservation['Date_arrivee'])) ?>
                                                    <br>
                                                    <i class="fas fa-calendar-minus"></i> <?= date('d/m/Y', strtotime($reservation['Date_depart'])) ?>
                                                </span>
                                            <?php elseif ($reservation['Date_reservation']): ?>
                                                <span style="color: rgba(255,255,255,0.5); font-size: 0.8rem;">
                                                    <i class="fas fa-calendar-alt"></i> <?= date('d/m/Y', strtotime($reservation['Date_reservation'])) ?>
                                                </span>
                                            <?php else: ?>
                                                <span style="color: rgba(255,255,255,0.3);">—</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php 
                                            $statut = strtolower($reservation['Statut'] ?? '');
                                            $statusClass = match($statut) {
                                                'confirmée' => 'confirmed',
                                                'en attente' => 'pending',
                                                'refusée', 'annulée' => 'cancelled',
                                                'terminée' => 'confirmed',
                                                default => ''
                                            };
                                            ?>
                                            <span class="status-badge status-<?= $statusClass ?>">
                                                <?php 
                                                    $labels = [
                                                        'confirmée' => 'Confirmée',
                                                        'en attente' => 'En attente',
                                                        'refusée' => 'Refusée',
                                                        'annulée' => 'Annulée',
                                                        'terminée' => 'Terminée'
                                                    ];
                                                    echo $labels[$statut] ?? ucfirst($reservation['Statut'] ?? 'Inconnu');
                                                ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if (strtolower($reservation['Statut'] ?? '') === 'en attente'): ?>
                                                <div class="action-buttons">
                                                    <button class="btn-accepter" onclick="accepterReservation(<?= $reservation['Id_reservation'] ?>)">
                                                        <i class="fas fa-check"></i> Accepter
                                                    </button>
                                                    <button class="btn-refuser" onclick="refuserReservation(<?= $reservation['Id_reservation'] ?>)">
                                                        <i class="fas fa-times"></i> Refuser
                                                    </button>
                                                </div>
                                            <?php elseif (strtolower($reservation['Statut'] ?? '') === 'confirmée'): ?>
                                                <button class="btn-annuler" onclick="annulerReservation(<?= $reservation['Id_reservation'] ?>)">
                                                    <i class="fas fa-ban"></i> Annuler
                                                </button>
                                            <?php else: ?>
                                                <span class="no-action">—</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="fas fa-inbox"></i>
                        <p>Aucune réservation trouvée</p>
                    </div>
                <?php endif; ?>
            </div>
        </main>

            <script>
            function accepterReservation(id) {
                const row = document.getElementById('reservation-' + id);
                const typeBadge = row ? row.querySelector('.type-badge') : null;
                let info = 'Acceptation en cours...';
                if (typeBadge && typeBadge.textContent.includes('Logement')) {
                    info = 'Acceptation en cours... Le logement deviendra indisponible.';
                }
                showMessage(info, 'info');

                fetch('/reservation/accepter', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: 'id_reservation=' + id
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showMessage(data.message || 'Reservation acceptee', 'success');
                        setTimeout(() => location.reload(), 2000);
                    } else {
                        showMessage(data.message || 'Erreur lors de l acceptation', 'error');
                    }
                })
                .catch(() => showMessage('Erreur de connexion', 'error'));
            }

            function refuserReservation(id) {
                showMessage('Refus en cours...', 'info');

                fetch('/reservation/refuser', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: 'id_reservation=' + id
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showMessage(data.message || 'Reservation refusee', 'success');
                        setTimeout(() => location.reload(), 2000);
                    } else {
                        showMessage(data.message || 'Erreur lors du refus', 'error');
                    }
                })
                .catch(() => showMessage('Erreur de connexion', 'error'));
            }

            function annulerReservation(id) {
                const row = document.getElementById('reservation-' + id);
                const typeBadge = row ? row.querySelector('.type-badge') : null;
                let info = 'Annulation en cours...';
                if (typeBadge && typeBadge.textContent.includes('Logement')) {
                    info = 'Annulation en cours... Le logement redeviendra disponible.';
                }
                showMessage(info, 'info');

                fetch('/reservation/annuler', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: 'id_reservation=' + id
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showMessage(data.message || 'Reservation annulee', 'success');
                        setTimeout(() => location.reload(), 2000);
                    } else {
                        showMessage(data.message || 'Erreur lors de l annulation', 'error');
                    }
                })
                .catch(() => showMessage('Erreur de connexion', 'error'));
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

                setTimeout(() => {
                    div.style.opacity = '0';
                    setTimeout(() => div.remove(), 400);
                }, 10000);
            }
        </script>
    </body>
</html>