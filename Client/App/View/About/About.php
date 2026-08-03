<?php 
require_once dirname(dirname(__DIR__)) . '/Core/Session.php';
$user = session_get_user();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>À propos - The Avotra Residence</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="/Css/Page.css">
</head>
<body>
    <?php require_once dirname(dirname(__FILE__)) . '/Partials/Navbar.php'; ?>
    
    <main class="about-page">
        <div class="about-container">
            <!-- Hero Section -->
            <div class="about-hero">
                <span class="about-badge">
                    <i class="fas fa-hotel"></i> À propos
                </span>
                <h1>The Aro Residence</h1>
                <p class="about-subtitle">
                    Découvrez l'histoire et l'excellence de notre résidence
                </p>
            </div>

            <!-- Histoire -->
            <div class="about-section">
                <div class="about-section-content">
                    <h2>
                        <i class="fas fa-book-open"></i>
                        Notre Histoire
                    </h2>
                    <p>
                        Nichée dans un cadre exceptionnel, The Aro Residence vous offre 
                        une expérience unique alliant confort, élégance et hospitalité chaleureuse. 
                        Chaque espace a été conçu pour créer des moments inoubliables pour vous, 
                        dans une atmosphère raffinée où chaque détail compte.
                    </p>
                    <p>
                        Résidence Aro a été créée pour accueillir les étudiants et les travailleurs venant des différentes régions de Madagascar, 
                        notamment des côtes, qui rencontrent des difficultés à trouver un logement fiable et sécurisé à Antananarivo. 
                        Notre objectif est d'offrir un environnement paisible, sécurisé et accueillant afin que chacun puisse se concentrer 
                        sur ses études ou son travail en toute sérénité.
                    </p>
                    <p>
                        Fondée avec la passion de l'accueil et le souci du détail, notre résidence 
                        s'engage à offrir à ses hôtes un séjour d'exception. Que ce soit pour un 
                        voyage d'affaires ou des vacances en famille, nous mettons tout en œuvre 
                        pour que votre expérience soit parfaite.
                    </p>
                </div>
                <div class="about-section-image">
                    <div class="about-image-placeholder">
                        <i class="fas fa-crown"></i>
                    </div>
                </div>
            </div>

            <div class="about-values">
                <h2>
                    <i class="fas fa-gem"></i>
                    Nos Valeurs
                </h2>
                <div class="values-grid">
                    <div class="value-card">
                        <div class="value-icon">
                            <i class="fas fa-heart"></i>
                        </div>
                        <h3>Hospitalité</h3>
                        <p>Un accueil chaleureux et personnalisé pour chaque hôte</p>
                    </div>
                    <div class="value-card">
                        <div class="value-icon">
                            <i class="fas fa-star"></i>
                        </div>
                        <h3>Excellence</h3>
                        <p>Des services de qualité supérieure pour un séjour parfait</p>
                    </div>
                    <div class="value-card">
                        <div class="value-icon">
                            <i class="fas fa-leaf"></i>
                        </div>
                        <h3>Authenticité</h3>
                        <p>Une expérience unique ancrée dans le charme local</p>
                    </div>
                    <div class="value-card">
                        <div class="value-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <h3>Famille</h3>
                        <p>Un cadre idéal pour des moments de partage en famille</p>
                    </div>
                </div>
            </div>

            <!-- L'Équipe -->
            <div class="about-team">
                <h2>
                    <i class="fas fa-user-tie"></i>
                    Notre Équipe
                </h2>
                <div class="team-grid">
                    <div class="team-card">
                        <div class="team-avatar">
                            <i class="fas fa-user-circle"></i>
                        </div>
                        <h3>Besandra Tina</h3>
                        <span class="team-role">Directrice Générale</span>
                        <p>Une visionnaire passionnée par l'art de recevoir</p>
                    </div>
                    <div class="team-card">
                        <div class="team-avatar">
                            <i class="fas fa-user-circle"></i>
                        </div>
                        <h3>Andriasoa Laetitia</h3>
                        <span class="team-role">Responsable Administrative</span>
                        <p>L'excellence opérationnelle au service de vos besoins</p>
                    </div>
                    <div class="team-card">
                        <div class="team-avatar">
                            <i class="fas fa-user-circle"></i>
                        </div>
                        <h3>Rakoto Jean</h3>
                        <span class="team-role">Réceptionniste</span>
                        <p>Votre premier sourire à la résidence</p>
                    </div>
                </div>
            </div>

            <!-- Chiffres Clés -->
            <div class="about-stats">
                <div class="stat-item">
                    <span class="stat-number">9</span>
                    <span class="stat-label">Logements</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">7</span>
                    <span class="stat-label">Services</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">100+</span>
                    <span class="stat-label">Clients satisfaits</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">5</span>
                    <span class="stat-label">Ans d'excellence</span>
                </div>
            </div>

            <!-- Retour -->
            <div class="about-back">
                <a href="/home" class="back-link">
                    <i class="fas fa-arrow-left"></i> Retour à l'accueil
                </a>
            </div>
        </div>
    </main>
</body>
</html>