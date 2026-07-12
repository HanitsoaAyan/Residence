<?php
// App/View/Partials/Navbar.php (Client)

require_once dirname(dirname(__DIR__)) . '/Core/Session.php';

$user = session_get_user();

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$annulation = false;
if (isset($_SESSION['flash_annulation'])) {
    $annulation = true;
    unset($_SESSION['flash_annulation']);
}

$reservations_client = [];
$profil_client = null;

if ($user && $user['Section'] === 'client') 
{
    require_once dirname(dirname(dirname(__DIR__))) . '/Config.php';
    global $pdo;
    
    $stmt = $pdo->prepare("
        SELECT u.Nom, u.Prenom, u.Email, c.CIN, c.Numero, c.Adresse
        FROM User u
        JOIN Client c ON c.Id_user = u.Id_user
        WHERE u.Id_user = ?
    ");
    $stmt->execute([$user['Id_user']]);
    $profil_client = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($profil_client) {
        $stmt = $pdo->prepare("
            SELECT r.Id_reservation, r.Date_reservation, r.Date_arrivee_prevu,
                   r.Date_depart_prevu, r.Nombre_client, r.Statut,
                   l.Type_logement, l.Numero AS Numero_logement,
                   MAX(p.Id_paiement) AS Id_paiement,
                   MAX(p.Montant) AS Montant_paiement,
                   MAX(p.Mode_paiement) AS Mode_paiement,
                   MAX(p.Statut) AS Statut_paiement,
                   GROUP_CONCAT(
                       DISTINCT CONCAT(s.Nom, '||', a.Quantite, '||', a.Date_service)
                       SEPARATOR ';;'
                   ) AS Services
            FROM Reservation r
            LEFT JOIN Logement l ON l.Id_logement = r.Id_logement
            LEFT JOIN Associer a ON a.Id_reservation = r.Id_reservation
            LEFT JOIN Service s ON s.Id_service = a.Id_service
            LEFT JOIN Paiement p ON p.Id_reservation = r.Id_reservation
            WHERE r.CIN_client = ?
            GROUP BY r.Id_reservation, r.Date_reservation, r.Date_arrivee_prevu,
                     r.Date_depart_prevu, r.Nombre_client, r.Statut,
                     l.Type_logement, l.Numero
            ORDER BY r.Date_reservation DESC
        ");
        $stmt->execute([$profil_client['CIN']]);
        $reservations_client = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>

<?php if ($annulation): ?>
<div class="toast-annulation" id="toast-annulation">
    Votre réservation est bien annulée.
</div>
<script>
    setTimeout(() => document.getElementById('toast-annulation')?.classList.add('show'), 100);
    setTimeout(() => document.getElementById('toast-annulation')?.classList.remove('show'), 10000);
</script>
<?php endif; ?>

<header>
    <nav class="nav">
        <div class="img">
            <img src="/img/LogodeResidenceAvotra.png" alt="Logo">
        </div>

        <div class="lien">
            <a href="/home" class="<?= ($_SERVER['REQUEST_URI'] == '/home' || $_SERVER['REQUEST_URI'] == '/') ? 'active' : '' ?>">Home</a>
            <a href="/logement" class="<?= ($_SERVER['REQUEST_URI'] == '/logement') ? 'active' : '' ?>">Logement</a>
            <a href="/service" class="<?= ($_SERVER['REQUEST_URI'] == '/service') ? 'active' : '' ?>">Service</a>
            <a href="/about" class="<?= ($_SERVER['REQUEST_URI'] == '/about') ? 'active' : '' ?>">About us</a>
            <a href="/contact" class="<?= ($_SERVER['REQUEST_URI'] == '/contact') ? 'active' : '' ?>">Contact us</a>
        </div>

        <div class="login">
            <?php if ($user): ?>
                <div class="nav-user-dropdown" id="nav-dropdown">
                    <button class="nav-username" id="nav-btn" onclick="toggleDropdown()">
                        <span class="avatar">
                            <?= strtoupper(mb_substr($user['Prenom'], 0, 1)) ?>
                        </span>
                        <?= htmlspecialchars($user['Prenom']) ?>
                        <span class="dropdown-arrow">▾</span>
                    </button>
                    <div class="dropdown-menu" id="dropdown-menu">
                        <div class="dropdown-header">
                            <div class="dropdown-name">
                                <?= htmlspecialchars($user['Prenom'] . ' ' . $user['Nom']) ?>
                            </div>
                            <div class="dropdown-section">
                                <?= htmlspecialchars($user['Section']) ?>
                            </div>
                        </div>
                        <a href="#" class="dropdown-item" onclick="openSidebar('profil'); return false;">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <circle cx="12" cy="8" r="4"/>
                                <path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/>
                            </svg>
                            Mon profil
                        </a>
                        <a href="#" class="dropdown-item" onclick="openSidebar('reservations'); return false;">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <rect x="3" y="4" width="18" height="18" rx="2"/>
                                <path d="M16 2v4M8 2v4M3 10h18"/>
                            </svg>
                            Mes réservations
                        </a>
                        <div class="dropdown-divider"></div>
                        <a href="/logout" class="dropdown-item dropdown-logout">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                                <polyline points="16 17 21 12 16 7"/>
                                <line x1="21" y1="12" x2="9" y2="12"/>
                            </svg>
                            Sign out
                        </a>
                    </div>
                </div>
            <?php else: ?>
                <a href="/login">Sign in</a>
            <?php endif; ?>
        </div>
    </nav>
</header>

<!-- Sidebar -->
<div class="sidebar-overlay" id="sidebar-overlay" onclick="closeSidebar()"></div>
<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <span class="sidebar-title" id="sidebar-title">Mon profil</span>
        <button class="sidebar-close" onclick="closeSidebar()">✕</button>
    </div>

    <div class="sidebar-panel" id="panel-profil">
        <?php if ($profil_client): ?>
            <div class="sidebar-avatar">
                <?= strtoupper(mb_substr($profil_client['Prenom'], 0, 1)) ?>
            </div>
            <div class="sidebar-fullname">
                <?= htmlspecialchars($profil_client['Prenom'] . ' ' . $profil_client['Nom']) ?>
            </div>
            <div class="sidebar-role">Client</div>

            <div class="sidebar-fields">
                <div class="sidebar-field">
                    <span class="sidebar-label">Email</span>
                    <span class="sidebar-value"><?= htmlspecialchars($profil_client['Email']) ?></span>
                </div>
                <div class="sidebar-field">
                    <span class="sidebar-label">CIN</span>
                    <span class="sidebar-value"><?= htmlspecialchars($profil_client['CIN']) ?></span>
                </div>
                <div class="sidebar-field">
                    <span class="sidebar-label">Téléphone</span>
                    <span class="sidebar-value"><?= htmlspecialchars($profil_client['Numero'] ?? '—') ?></span>
                </div>
                <div class="sidebar-field">
                    <span class="sidebar-label">Adresse</span>
                    <span class="sidebar-value"><?= htmlspecialchars($profil_client['Adresse'] ?? '—') ?></span>
                </div>
            </div>
        <?php else: ?>
            <p class="sidebar-empty">Profil introuvable.</p>
        <?php endif; ?>
    </div>

    <div class="sidebar-panel hidden" id="panel-reservations">
        <?php if (!empty($reservations_client)): ?>
            <?php foreach ($reservations_client as $r): ?>
                <?php
                    $liste_services = [];
                    if (!empty($r['Services'])) {
                        foreach (explode(';;', $r['Services']) as $item) {
                            $parts = explode('||', $item);
                            if (count($parts) === 3) {
                                $liste_services[] = [
                                    'nom'      => $parts[0],
                                    'quantite' => $parts[1],
                                    'date'     => $parts[2]
                                ];
                            }
                        }
                    }
                    $statut_classe = strtolower(str_replace(['é', ' '], ['e', '-'], $r['Statut']));
                    $est_annulee = ($statut_classe === 'annulee');
                ?>
                <div class="resa-item">
                    <div class="resa-item-header">
                        <span class="resa-item-num">#<?= $r['Id_reservation'] ?></span>
                        <span class="resa-statut resa-statut-<?= $statut_classe ?>">
                            <?= htmlspecialchars($r['Statut']) ?>
                        </span>
                    </div>

                    <?php if ($r['Type_logement']): ?>
                        <div class="resa-item-logement">
                            <?= htmlspecialchars($r['Type_logement']) ?>
                            <?php if ($r['Numero_logement']): ?>
                                — <?= htmlspecialchars($r['Numero_logement']) ?>
                            <?php endif; ?>
                        </div>
                        <div class="resa-item-dates">
                            <?= date('d/m/Y', strtotime($r['Date_arrivee_prevu'])) ?>
                            →
                            <?= date('d/m/Y', strtotime($r['Date_depart_prevu'])) ?>
                            <?php if ($r['Nombre_client']): ?>
                                — <?= $r['Nombre_client'] ?> pers.
                            <?php endif; ?>
                        </div>
                    <?php else: ?>
                        <div class="resa-item-logement">Service uniquement</div>
                    <?php endif; ?>

                    <?php if (!empty($liste_services)): ?>
                        <div class="resa-item-services">
                            <?php foreach ($liste_services as $svc): ?>
                                <div class="resa-service-line">
                                    <span class="resa-service-nom"><?= htmlspecialchars($svc['nom']) ?></span>
                                    <span class="resa-service-detail">
                                        <?= $svc['quantite'] ?> pers. —
                                        <?= date('d/m/Y', strtotime($svc['date'])) ?>
                                    </span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <div class="resa-item-footer">
                        Réservé le <?= date('d/m/Y', strtotime($r['Date_reservation'])) ?>
                    </div>

                    <?php if ($r['Montant_paiement']): ?>
                        <div class="resa-item-paiement">
                            <span>Paiement : <?= htmlspecialchars($r['Mode_paiement']) ?></span>
                            <span class="resa-paiement-montant">
                                <?= number_format($r['Montant_paiement'], 0, ',', ' ') ?> Ar
                            </span>
                            <span class="resa-paiement-statut resa-paiement-<?= strtolower($r['Statut_paiement']) ?>">
                                <?= htmlspecialchars($r['Statut_paiement']) ?>
                            </span>
                        </div>
                    <?php elseif ($r['Statut'] === 'confirmée'): ?>
                        <a href="/paiement?id_reservation=<?= $r['Id_reservation'] ?>" class="resa-pay-btn">
                            Procéder au paiement
                        </a>
                    <?php endif; ?>

                    <?php if (!$est_annulee): ?>
                        <form method="POST" action="/reservation/annuler"
                              class="resa-cancel-form"
                              onsubmit="return confirm('Voulez-vous vraiment annuler cette réservation ?');">
                            <input type="hidden" name="id_reservation" value="<?= $r['Id_reservation'] ?>">
                            <button type="submit" class="resa-cancel-btn">Annuler la réservation</button>
                        </form>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="sidebar-empty">
                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" opacity="0.3">
                    <rect x="3" y="4" width="18" height="18" rx="2"/>
                    <path d="M16 2v4M8 2v4M3 10h18"/>
                </svg>
                <p>Aucune réservation pour le moment.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
    function toggleDropdown() {
        const menu = document.getElementById('dropdown-menu');
        const btn  = document.getElementById('nav-btn');
        menu.classList.toggle('show');
        btn.classList.toggle('open');
    }

    document.addEventListener('click', function(e) {
        const dropdown = document.getElementById('nav-dropdown');
        if (dropdown && !dropdown.contains(e.target)) {
            document.getElementById('dropdown-menu').classList.remove('show');
            document.getElementById('nav-btn').classList.remove('open');
        }
    });

    function openSidebar(panel) {
        document.getElementById('dropdown-menu').classList.remove('show');
        document.getElementById('nav-btn').classList.remove('open');

        document.querySelectorAll('.sidebar-panel').forEach(p => p.classList.add('hidden'));
        document.getElementById('panel-' + panel).classList.remove('hidden');

        const titres = { profil: 'Mon profil', reservations: 'Mes réservations' };
        document.getElementById('sidebar-title').textContent = titres[panel];

        document.getElementById('sidebar').classList.add('open');
        document.getElementById('sidebar-overlay').classList.add('show');
        document.body.style.overflow = 'hidden';
    }

    function closeSidebar() {
        document.getElementById('sidebar').classList.remove('open');
        document.getElementById('sidebar-overlay').classList.remove('show');
        document.body.style.overflow = '';
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeSidebar();
    });

    let ancienStatuts = {};
    let premierPassage = true;

    async function verifierStatutReservations() {
        try {
            const res = await fetch('/reservation/statut');
            const data = await res.json();
            if (data.error) return;
            data.forEach(r => {
                const id = r.Id_reservation;
                const nouveauStatut = r.Statut;
                if (!premierPassage && ancienStatuts[id] && ancienStatuts[id] !== nouveauStatut) {
                    afficherNotifStatut(id, nouveauStatut);
                }
                ancienStatuts[id] = nouveauStatut;
            });
            premierPassage = false;
        } catch (e) {
            console.error('Erreur polling statut', e);
        }
    }

    function afficherNotifStatut(id, statut) {
        const toast = document.createElement('div');
        toast.className = 'toast-statut';
        toast.textContent = `Réservation #${id} : ${statut}`;
        document.body.appendChild(toast);
        setTimeout(() => toast.classList.add('show'), 50);
        setTimeout(() => {
            toast.classList.remove('show');
            setTimeout(() => toast.remove(), 400);
        }, 6000);
        setTimeout(() => location.reload(), 2000);
    }

    verifierStatutReservations();
    setInterval(verifierStatutReservations, 8000);
</script>