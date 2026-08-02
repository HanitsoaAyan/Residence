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
$factures_client = [];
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

        $stmt = $pdo->prepare("
            SELECT f.Id_facture, f.Reference, f.Date, f.Montant,
                   p.Mode_paiement, p.Id_reservation
            FROM Facture f
            LEFT JOIN Paiement p ON p.Id_paiement = f.Id_paiement
            WHERE f.CIN_client = ?
            ORDER BY f.Date DESC
        ");
        $stmt->execute([$profil_client['CIN']]);
        $factures_client = $stmt->fetchAll(PDO::FETCH_ASSOC);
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

<style>
.fac-doc {
    background: rgba(255,255,255,0.04);
    border: 1px solid rgba(255,255,255,0.08);
    border-radius: 12px;
    padding: 18px 16px;
}
.fac-doc-header {
    border-bottom: 1px solid rgba(201,168,76,0.35);
    padding-bottom: 12px;
    margin-bottom: 14px;
}
.fac-doc-brand {
    font-family: 'Playfair Display', serif;
    color: #c9a84c;
    font-size: 1.15rem;
    font-weight: 600;
}
.fac-doc-type {
    color: rgba(255,255,255,0.45);
    font-size: 0.75rem;
    margin-top: 2px;
}
.fac-doc-ref {
    color: #fff;
    font-weight: 600;
    font-size: 0.9rem;
    margin-top: 6px;
}
.fac-doc-meta {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 16px;
}
.fac-label {
    color: rgba(255,255,255,0.4);
    font-size: 0.65rem;
    text-transform: uppercase;
    letter-spacing: 0.6px;
    margin-bottom: 3px;
}
.fac-value {
    color: #fff;
    font-size: 0.85rem;
    font-weight: 500;
}
.fac-value-muted {
    color: rgba(255,255,255,0.45);
    font-size: 0.75rem;
}
.fac-doc-section { margin-bottom: 14px; }
.fac-ligne {
    padding: 10px 0;
    border-bottom: 1px solid rgba(255,255,255,0.05);
}
.fac-ligne-titre {
    color: #fff;
    font-size: 0.85rem;
    font-weight: 500;
}
.fac-ligne-sous {
    color: rgba(255,255,255,0.45);
    font-size: 0.75rem;
    margin-top: 3px;
    line-height: 1.4;
}
.fac-doc-total {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-top: 12px;
    border-top: 1px solid rgba(201,168,76,0.35);
    color: #c9a84c;
    font-size: 1rem;
    font-weight: 600;
}
.fac-doc-footer {
    text-align: center;
    color: rgba(255,255,255,0.3);
    font-size: 0.7rem;
    margin-top: 16px;
}
.facture-item:hover {
    background: rgba(255,255,255,0.04);
}
</style>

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
                        <span class="nav-badge hidden" id="nav-badge-count">0</span>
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
                        <a href="#" class="dropdown-item" onclick="openSidebar('factures'); return false;">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path d="M6 2h9l5 5v13a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2z"/>
                                <path d="M14 2v6h6"/>
                            </svg>
                            Mes factures
                            <span class="item-badge hidden" id="item-badge-factures">0</span>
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

                    $statut_pay = strtolower(trim($r['Statut_paiement'] ?? ''));
                    $statut_pay = str_replace(['é', 'è'], 'e', $statut_pay);
                    $est_paye   = ($statut_pay === 'paye');
                    $en_attente = ($statut_pay === 'en attente' || $statut_pay === 'en_attente');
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
                            <span class="resa-paiement-statut resa-paiement-<?= $est_paye ? 'paye' : 'attente' ?>">
                                <?= $est_paye ? 'Payé' : 'En attente' ?>
                            </span>
                        </div>

                        <?php if (!$est_paye && $r['Statut'] === 'confirmée'): ?>
                            <a href="/paiement?id_reservation=<?= $r['Id_reservation'] ?>" class="resa-pay-btn">
                                Modifier le mode de paiement
                            </a>
                        <?php endif; ?>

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

    <div class="sidebar-panel hidden" id="panel-factures">
        <div id="factures-liste">
        <?php if (!empty($factures_client)): ?>
            <?php foreach ($factures_client as $f): ?>
                <div class="facture-item" onclick="ouvrirDetailFacture(<?= (int)$f['Id_facture'] ?>)" style="cursor:pointer;">
                    <div class="facture-item-header">
                        <span class="facture-ref"><?= htmlspecialchars($f['Reference']) ?></span>
                        <span class="facture-montant">
                            <?= number_format($f['Montant'], 0, ',', ' ') ?> Ar
                        </span>
                    </div>
                    <div class="facture-item-detail">
                        Réservation #<?= $f['Id_reservation'] ?>
                        — <?= htmlspecialchars($f['Mode_paiement'] ?? '') ?>
                    </div>
                    <div class="facture-item-date">
                        Émise le <?= date('d/m/Y', strtotime($f['Date'])) ?>
                    </div>
                    <div style="margin-top:6px;font-size:0.75rem;color:#c9a84c;">
                        Voir le détail →
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="sidebar-empty">
                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" opacity="0.3">
                    <path d="M6 2h9l5 5v13a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2z"/>
                    <path d="M14 2v6h6"/>
                </svg>
                <p>Aucune facture pour le moment.</p>
            </div>
        <?php endif; ?>
        </div>

        <div id="facture-detail-view" class="hidden" style="padding:0 4px;">
            <button type="button" onclick="fermerDetailFacture()"
                    style="background:none;border:none;color:rgba(255,255,255,0.5);cursor:pointer;margin-bottom:12px;font-size:0.85rem;">
                ← Retour aux factures
            </button>
            <div id="facture-detail-content"></div>
        </div>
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

        const titres = { profil: 'Mon profil', reservations: 'Mes réservations', factures: 'Mes factures' };
        document.getElementById('sidebar-title').textContent = titres[panel];

        document.getElementById('sidebar').classList.add('open');
        document.getElementById('sidebar-overlay').classList.add('show');
        document.body.style.overflow = 'hidden';

        if (panel === 'factures') {
            fermerDetailFacture();
            chargerListeFactures();
            marquerFacturesVues();
        }
    }

    function closeSidebar() {
        document.getElementById('sidebar').classList.remove('open');
        document.getElementById('sidebar-overlay').classList.remove('show');
        document.body.style.overflow = '';
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeSidebar();
    });

    // ── POLLING STATUT RESERVATIONS ──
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

    // ── NOTIFICATION FACTURES ──
    function getFacturesVues() {
        try {
            return JSON.parse(localStorage.getItem('factures_vues') || '[]');
        } catch (e) {
            return [];
        }
    }

    function marquerFacturesVues() {
        const idsActuelles = <?= json_encode(array_column($factures_client, 'Id_facture')) ?>;
        localStorage.setItem('factures_vues', JSON.stringify(idsActuelles));
        mettreAJourBadges();
    }

    function mettreAJourBadges() {
        const vues = getFacturesVues();
        const idsActuelles = <?= json_encode(array_column($factures_client, 'Id_facture')) ?>;
        const nonVues = idsActuelles.filter(id => !vues.includes(id));

        const navBadge = document.getElementById('nav-badge-count');
        const itemBadge = document.getElementById('item-badge-factures');

        if (nonVues.length > 0) {
            navBadge.textContent = nonVues.length;
            navBadge.classList.remove('hidden');
            itemBadge.textContent = nonVues.length;
            itemBadge.classList.remove('hidden');
        } else {
            navBadge.classList.add('hidden');
            itemBadge.classList.add('hidden');
        }
    }

    let ancienIdsFactures = null;

    async function verifierNouvellesFactures() {
        try {
            const res = await fetch('/facture/statut');
            const data = await res.json();
            if (data.error) return;

            const idsRecues = data.map(f => f.Id_facture);

            if (ancienIdsFactures !== null) {
                const nouvelles = idsRecues.filter(id => !ancienIdsFactures.includes(id));
                if (nouvelles.length > 0) {
                    const derniereFacture = data.find(f => f.Id_facture === nouvelles[0]);
                    afficherNotifFacture(derniereFacture.Reference);
                }
            }
            ancienIdsFactures = idsRecues;
            mettreAJourBadges();
        } catch (e) {
            console.error('Erreur polling factures', e);
        }
    }

    function afficherNotifFacture(reference) {
        const toast = document.createElement('div');
        toast.className = 'toast-statut toast-facture';
        toast.textContent = `Nouvelle facture disponible : ${reference}`;
        document.body.appendChild(toast);
        setTimeout(() => toast.classList.add('show'), 50);
        setTimeout(() => {
            toast.classList.remove('show');
            setTimeout(() => toast.remove(), 400);
        }, 6000);
    }

    // ── DÉTAIL FACTURE ──
    function formatAr(n) {
        return Number(n || 0).toLocaleString('fr-FR') + ' Ar';
    }

    function formatDate(d) {
        if (!d) return '—';
        const x = new Date(d);
        if (isNaN(x)) return d;
        return x.toLocaleDateString('fr-FR');
    }

    function escapeHtml(s) {
        return String(s).replace(/[&<>"']/g, c => ({
            '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'
        }[c]));
    }

    async function chargerListeFactures() {
        try {
            const res = await fetch('/facture/statut');
            const data = await res.json();
            if (data.error) return;

            const liste = document.getElementById('factures-liste');
            if (!liste) return;

            if (!data.length) {
                liste.innerHTML = '<div class="sidebar-empty"><p>Aucune facture pour le moment.</p></div>';
                return;
            }

            liste.innerHTML = data.map(f => `
                <div class="facture-item" onclick="ouvrirDetailFacture(${f.Id_facture})" style="cursor:pointer;">
                    <div class="facture-item-header">
                        <span class="facture-ref">${escapeHtml(f.Reference || '')}</span>
                        <span class="facture-montant">${formatAr(f.Montant)}</span>
                    </div>
                    <div class="facture-item-detail">
                        Réservation #${f.Id_reservation || '—'} — ${escapeHtml(f.Mode_paiement || '')}
                    </div>
                    <div class="facture-item-date">Émise le ${formatDate(f.Date)}</div>
                    <div style="margin-top:6px;font-size:0.75rem;color:#c9a84c;">Voir le détail →</div>
                </div>
            `).join('');
        } catch (e) {
            console.error(e);
        }
    }

    async function ouvrirDetailFacture(id) {
        const liste = document.getElementById('factures-liste');
        const detail = document.getElementById('facture-detail-view');
        const content = document.getElementById('facture-detail-content');
        if (!detail || !content) return;

        content.innerHTML = '<p style="color:rgba(255,255,255,0.4);">Chargement…</p>';
        if (liste) liste.classList.add('hidden');
        detail.classList.remove('hidden');

        try {
            const res = await fetch('/facture/detail?id=' + id);
            const f = await res.json();
            if (f.error) {
                content.innerHTML = '<p style="color:#e74c3c;">Facture introuvable.</p>';
                return;
            }

            let lignes = '';

            if (f.Type_logement) {
                let desc = escapeHtml(f.Type_logement);
                if (f.Logement_numero) desc += ' — N° ' + escapeHtml(f.Logement_numero);
                let sous = '';
                if (f.Date_arrivee_prevu && f.Date_depart_prevu) {
                    sous = formatDate(f.Date_arrivee_prevu) + ' → ' + formatDate(f.Date_depart_prevu);
                }
                if (f.Nombre_client) sous += (sous ? ' · ' : '') + f.Nombre_client + ' pers.';
                lignes += `
                    <div class="fac-ligne">
                        <div class="fac-ligne-titre">Séjour — Réservation #${f.Id_reservation || ''}</div>
                        <div class="fac-ligne-sous">${desc}${sous ? '<br>' + sous : ''}</div>
                    </div>`;
            }

            if (f.services && f.services.length) {
                f.services.forEach(s => {
                    const prixLigne = (Number(s.Prix) || 0) * (Number(s.Quantite) || 1);
                    lignes += `
                        <div class="fac-ligne">
                            <div class="fac-ligne-titre">Service — ${escapeHtml(s.Nom || '')}</div>
                            <div class="fac-ligne-sous">
                                Qté : ${s.Quantite || 1}
                                ${s.Date_service ? ' · ' + formatDate(s.Date_service) : ''}
                                · ${formatAr(prixLigne)}
                            </div>
                        </div>`;
                });
            }

            if (!lignes) {
                lignes = `<div class="fac-ligne"><div class="fac-ligne-titre">Réservation #${f.Id_reservation || '—'}</div></div>`;
            }

            content.innerHTML = `
                <div class="fac-doc">
                    <div class="fac-doc-header">
                        <div class="fac-doc-brand">The Avotra Residence</div>
                        <div class="fac-doc-type">Facture officielle</div>
                        <div class="fac-doc-ref">${escapeHtml(f.Reference || '')}</div>
                    </div>
                    <div class="fac-doc-meta">
                        <div>
                            <div class="fac-label">Client</div>
                            <div class="fac-value">${escapeHtml((f.Prenom || '') + ' ' + (f.Nom || ''))}</div>
                            <div class="fac-value-muted">${escapeHtml(f.Email || '')}</div>
                            ${f.Numero ? '<div class="fac-value-muted">' + escapeHtml(f.Numero) + '</div>' : ''}
                        </div>
                        <div style="text-align:right;">
                            <div class="fac-label">Date</div>
                            <div class="fac-value">${formatDate(f.Date)}</div>
                            <div class="fac-label" style="margin-top:8px;">Paiement</div>
                            <div class="fac-value">${escapeHtml(f.Mode_paiement || '')}</div>
                        </div>
                    </div>
                    <div class="fac-doc-section">
                        <div class="fac-label">Détail des achats</div>
                        ${lignes}
                    </div>
                    <div class="fac-doc-total">
                        <span>Total payé</span>
                        <span>${formatAr(f.Montant)}</span>
                    </div>
                    <div class="fac-doc-footer">Preuve de paiement — The Avotra Residence</div>
                </div>
            `;
        } catch (e) {
            console.error(e);
            content.innerHTML = '<p style="color:#e74c3c;">Erreur de chargement.</p>';
        }
    }

    function fermerDetailFacture() {
        const liste = document.getElementById('factures-liste');
        const detail = document.getElementById('facture-detail-view');
        if (liste) liste.classList.remove('hidden');
        if (detail) detail.classList.add('hidden');
    }

    mettreAJourBadges();
    verifierNouvellesFactures();
    setInterval(verifierNouvellesFactures, 8000);
</script>