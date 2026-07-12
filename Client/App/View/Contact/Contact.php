<?php 
require_once dirname(dirname(__DIR__)) . '/Core/Session.php';
$user = session_get_user();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact - The Avotra Residence</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="/Css/Page.css">
</head>
<body>
    <?php require_once dirname(dirname(__FILE__)) . '/Partials/Navbar.php'; ?>
    
    <main class="contact-page">
        <div class="contact-container">
            <!-- Hero Section -->
            <div class="contact-hero">
                <span class="contact-badge">
                    <i class="fas fa-envelope"></i> Contact
                </span>
                <h1>Nous Contacter</h1>
                <p class="contact-subtitle">
                    Notre équipe est à votre disposition pour répondre à toutes vos questions
                </p>
            </div>

            <div class="contact-grid">
                <!-- Informations de contact -->
                <div class="contact-info">
                    <h2>
                        <i class="fas fa-info-circle"></i>
                        Informations
                    </h2>
                    
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-building"></i>
                        </div>
                        <div class="contact-detail">
                            <span class="contact-label">Nom</span>
                            <span class="contact-value">The Avotra Residence</span>
                        </div>
                    </div>

                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="contact-detail">
                            <span class="contact-label">Adresse</span>
                            <span class="contact-value">Lot IV M 22 Antananarivo, Madagascar</span>
                        </div>
                    </div>

                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="contact-detail">
                            <span class="contact-label">Email</span>
                            <span class="contact-value">contact@avotra-residence.com</span>
                        </div>
                    </div>

                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div class="contact-detail">
                            <span class="contact-label">Téléphone</span>
                            <span class="contact-value">+261 34 10 467 01</span>
                        </div>
                    </div>

                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-user-tie"></i>
                        </div>
                        <div class="contact-detail">
                            <span class="contact-label">Directeur</span>
                            <span class="contact-value">Besandra Tina</span>
                        </div>
                    </div>

                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="contact-detail">
                            <span class="contact-label">Horaires d'ouverture</span>
                            <span class="contact-value">Lun - Dim : 8h00 - 20h00</span>
                        </div>
                    </div>

                    <!-- Réceptionniste -->
                    <div class="contact-receptionist">
                        <h3>
                            <i class="fas fa-user-circle"></i>
                            Réceptionniste
                        </h3>
                        <div class="receptionist-info">
                            <div class="receptionist-avatar">
                                <i class="fas fa-user"></i>
                            </div>
                            <div class="receptionist-details">
                                <span class="receptionist-name">Rakoto Jean</span>
                                <span class="receptionist-phone">+261 34 20 296 02</span>
                                <span class="receptionist-email">reception@avotra-residence.com</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Formulaire de contact -->
                <div class="contact-form-container">
                    <h2>
                        <i class="fas fa-paper-plane"></i>
                        Envoyez-nous un message
                    </h2>
                    
                    <form class="contact-form" method="POST" action="/contact/send">
                        <div class="form-group">
                            <label for="name">
                                <i class="fas fa-user"></i> Nom complet
                            </label>
                            <input type="text" id="name" name="name" placeholder="Votre nom" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="email">
                                <i class="fas fa-envelope"></i> Email
                            </label>
                            <input type="email" id="email" name="email" placeholder="votre@email.com" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="subject">
                                <i class="fas fa-tag"></i> Sujet
                            </label>
                            <input type="text" id="subject" name="subject" placeholder="Sujet de votre message" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="message">
                                <i class="fas fa-comment"></i> Message
                            </label>
                            <textarea id="message" name="message" rows="5" placeholder="Votre message..." required></textarea>
                        </div>
                        
                        <button type="submit" class="btn-send">
                            <i class="fas fa-paper-plane"></i> Envoyer
                        </button>
                    </form>
                </div>
            </div>

            <!-- Retour -->
            <div class="contact-back">
                <a href="/home" class="back-link">
                    <i class="fas fa-arrow-left"></i> Retour à l'accueil
                </a>
            </div>
        </div>
    </main>
</body>
</html>