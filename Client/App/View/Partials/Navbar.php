<header>
    <nav class="nav">
        <div class="img">
            <img src="/img/LogodeResidenceAvotra.png" alt="Logo">
        </div>

        <div class="lien">
            <a href="/home">Home</a>
            <a href="/logement">Logement</a>
            <a href="/service">Service</a>
            <a href="/about">About us</a>
            <a href="/contact">Contact us</a>
        </div>

        <div class="login">
            <?php if (isset($user) && $user): ?>
                <span class="nav-username">
                    <?= htmlspecialchars($user['Prenom'] . ' ' . $user['Nom']) ?>
                </span>
                <a href="/logout">Sign out</a>
            <?php else: ?>
                <a href="/login">Sign in</a>
            <?php endif; ?>
        </div>
    </nav>
</header>