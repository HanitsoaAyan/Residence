<?php
// App/View/Partials/Navbar.php
$user = session_get_user();
?>
<header>
    <nav class="nav">
        <div class="img">
            <img src="/img/LogodeResidenceAvotra.png" alt="Logo">
        </div>

        <div class="lien">
            <a href="/home">Home</a>
            <a href="/reservation">Reservation</a>
            <a href="/paiement">Paiement</a>
            <a href="/facture">Facture</a>
        </div>

        <div class="login">
            <?php if ($user): ?>
                <span class="nav-username">
                    <i class="fas fa-user-circle"></i>
                    <?= htmlspecialchars($user['Prenom'] . ' ' . $user['Nom']) ?>
                </span>
                <a href="/logout" style="color: #e74c3c;">
                    <i class="fas fa-sign-out-alt"></i> Déconnexion
                </a>
            <?php else: ?>
                <a href="/login">Se connecter</a>
            <?php endif; ?>
        </div>
    </nav>
</header>