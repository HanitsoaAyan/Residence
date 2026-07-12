<!-- App/View/Home/Home.php -->
<?php 
$user = session_get_user();
$stats = getDashboardStats();
$recentReservations = getRecentReservations();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Avotra Residence — Espace Réceptionniste</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="/Css/Home.css">
</head>
<body>
    <?php require_once APP_ROOT . '/App/View/Partials/Navbar.php'; ?>
    
    <main class="main-content">
        <div class="hero-section">
            <span class="logo-icon">
                <i class="fas fa-crown"></i>
            </span>
            <h1>
                The Avotra <span>Residence</span>
            </h1>
            <p class="subtitle">
                Bienvenue dans l'espace réceptionniste. Gérez les réservations, 
                les paiements et offrez une expérience d'excellence à nos hôtes.
            </p>
            <div class="welcome-user">
                <i class="fas fa-user-circle"></i>
                <?= htmlspecialchars($user['Prenom'] . ' ' . $user['Nom']) ?>
                <span class="separator">|</span>
                <i class="fas fa-shield-alt"></i>
                Réceptionniste
            </div>
            <div class="date-display">
                <i class="far fa-calendar-alt"></i>
                <?= date('l d F Y') ?>
            </div>
        </div>

    </main>
</body>
</html>