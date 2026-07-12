<?php
require_once dirname(dirname(__DIR__)) . '/Core/Session.php';
$user = session_get_user();

$profil_directeur = null;
if ($user && $user['Section'] === 'directeur') {
    require_once dirname(dirname(dirname(__DIR__))) . '/Config.php';
    global $pdo;

    $stmt = $pdo->prepare("
        SELECT u.Nom, u.Prenom, u.Email, u.Section
        FROM User u
        WHERE u.Id_user = ?
    ");
    $stmt->execute([$user['Id_user']]);
    $profil_directeur = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<header class="dir-header">
    <div class="dir-header-logo">
        <img src="/img/LogodeResidenceAvotra.png" alt="Logo">
        <span>Résidence Avotra </span>
    </div>

    <nav class="dir-nav">
        <a href="/directeur/dashboard" class="dir-nav-link <?= ($_SERVER['REQUEST_URI'] == '/directeur/dashboard') ? 'active' : '' ?>">Dashboard</a>
        <a href="/directeur/budget" class="dir-nav-link <?= ($_SERVER['REQUEST_URI'] == '/directeur/budget') ? 'active' : '' ?>">Budget</a>
        <a href="/directeur/rapport" class="dir-nav-link <?= ($_SERVER['REQUEST_URI'] == '/directeur/rapport') ? 'active' : '' ?>">Rapport</a>
    </nav>
    <div class="dir-header-user">
        <div class="dir-user-dropdown" id="dir-user-dropdown">
            <button class="dir-username" id="dir-user-btn" onclick="toggleDirDropdown()">
                <span class="dir-avatar">
                    <?= strtoupper(mb_substr($user['Prenom'], 0, 1)) ?>
                </span>
                <?= htmlspecialchars($user['Prenom']) ?>
                <span class="dropdown-arrow">▾</span>
            </button>
            <div class="dir-dropdown-menu" id="dir-dropdown-menu">
                <div class="dir-dropdown-header">
                    <div class="dir-dropdown-name">
                        <?= htmlspecialchars($user['Prenom'] . ' ' . $user['Nom']) ?>
                    </div>
                    <div class="dir-dropdown-section">
                        <?= htmlspecialchars($user['Section']) ?>
                    </div>
                </div>
                <a href="#" class="dir-dropdown-item" onclick="openDirSidebar(); return false;">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <circle cx="12" cy="8" r="4"/>
                        <path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/>
                    </svg>
                    Mon profil
                </a>
                <div class="dir-dropdown-divider"></div>
                <a href="/logout" class="dir-dropdown-item dir-dropdown-logout">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                        <polyline points="16 17 21 12 16 7"/>
                        <line x1="21" y1="12" x2="9" y2="12"/>
                    </svg>
                    Déconnexion
                </a>
            </div>
        </div>
    </div>
</header>


<div class="sidebar-overlay" id="dir-sidebar-overlay" onclick="closeDirSidebar()"></div>
<div class="sidebar" id="dir-sidebar">
    <div class="sidebar-header">
        <span class="sidebar-title">Mon profil</span>
        <button class="sidebar-close" onclick="closeDirSidebar()">✕</button>
    </div>

    <div class="sidebar-panel">
        <?php if ($profil_directeur): ?>
            <div class="sidebar-avatar">
                <?= strtoupper(mb_substr($profil_directeur['Prenom'], 0, 1)) ?>
            </div>
            <div class="sidebar-fullname">
                <?= htmlspecialchars($profil_directeur['Prenom'] . ' ' . $profil_directeur['Nom']) ?>
            </div>
            <div class="sidebar-role">Directeur</div>

            <div class="sidebar-fields">
                <div class="sidebar-field">
                    <span class="sidebar-label">Email</span>
                    <span class="sidebar-value"><?= htmlspecialchars($profil_directeur['Email']) ?></span>
                </div>
            </div>
        <?php else: ?>
            <p class="sidebar-empty">Profil introuvable.</p>
        <?php endif; ?>
    </div>
</div>

<script>
    function toggleDirDropdown() {
        document.getElementById('dir-dropdown-menu').classList.toggle('show');
        document.getElementById('dir-user-btn').classList.toggle('open');
    }

    document.addEventListener('click', function(e) {
        const dropdown = document.getElementById('dir-user-dropdown');
        if (dropdown && !dropdown.contains(e.target)) {
            document.getElementById('dir-dropdown-menu').classList.remove('show');
            document.getElementById('dir-user-btn').classList.remove('open');
        }
    });

    function openDirSidebar() {
        document.getElementById('dir-dropdown-menu').classList.remove('show');
        document.getElementById('dir-user-btn').classList.remove('open');
        document.getElementById('dir-sidebar').classList.add('open');
        document.getElementById('dir-sidebar-overlay').classList.add('show');
        document.body.style.overflow = 'hidden';
    }

    function closeDirSidebar() {
        document.getElementById('dir-sidebar').classList.remove('open');
        document.getElementById('dir-sidebar-overlay').classList.remove('show');
        document.body.style.overflow = '';
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeDirSidebar();
    });
</script>