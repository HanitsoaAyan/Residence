<?php
$user = session_get_user();
$current_uri = $_SERVER['REQUEST_URI'];
?>
<header>
    <nav class="nav">
        <div class="img">
            <img src="/img/LogodeResidenceAvotra.png" alt="Logo">
            <span class="logo-text">Residence</span>
        </div>

        <div class="lien">
            <a href="/admin/dashboard" class="<?= ($current_uri == '/admin/dashboard') ? 'active' : '' ?>">
                Dashboard
            </a>
            <a href="/admin/users" class="<?= ($current_uri == '/admin/users') ? 'active' : '' ?>">
                Utilisateurs
            </a>
            <a href="/admin/logements" class="<?= ($current_uri == '/admin/logements') ? 'active' : '' ?>">
                Logements
            </a>
            <a href="/admin/services" class="<?= ($current_uri == '/admin/services') ? 'active' : '' ?>">
                Services
            </a>
            <a href="/admin/reservations" class="<?= ($current_uri == '/admin/reservations') ? 'active' : '' ?>">
                Reservations
            </a>
            <a href="/admin/factures" class="<?= ($current_uri == '/admin/factures') ? 'active' : '' ?>">
                Factures
            </a>
            <a href="/admin/rapports" class="<?= ($current_uri == '/admin/rapports') ? 'active' : '' ?>">
                Rapports
            </a>
        </div>

        <div class="login">
            <?php if ($user): ?>
                <span class="nav-username">
                    <i class="fas fa-user-circle"></i>
                    <?= htmlspecialchars($user['Prenom'] . ' ' . $user['Nom']) ?>
                </span>
                <a href="/logout" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i> Déconnexion
                </a>
            <?php else: ?>
                <a href="/login">Se connecter</a>
            <?php endif; ?>
        </div>
    </nav>
</header>