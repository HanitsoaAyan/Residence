<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portail du Personnel</title>
    <link rel="stylesheet" href="/Css/Index.css">
</head>
<body>
    <main>
        <div class="bg-overlay"></div>
        <div class="container">
            <div class="badge">
                <svg viewBox="0 0 24 24" width="11" height="11">
                    <circle cx="12" cy="12" r="10" stroke="#c9a84c" stroke-width="1.5" fill="none"/>
                    <path d="M12 8v4l3 3" stroke="#c9a84c" stroke-width="1.5"/>
                </svg>
                <span>Espace Employé</span>
            </div>
            <h1>Choisissez votre poste pour continuer.</h1>

            <p class="description">
                Deux accès distincts vous attendent : le registre de réception, 
                protégé par une connexion, et la pointeuse, ouverte en un geste 
                pour marquer vos heures.
            </p>

            <div class="carousel-wrapper">
                <button class="carousel-btn prev" onclick="moveCarousel(-1)">‹</button>
                
                <div class="carousel-container">
                    <div class="carousel-track" id="carouselTrack">
                        <!-- Carte 1 : Accès Protégé -->
                        <div class="choice-card">
                            <div class="card-glow"></div>
                            <span class="choice-number">01</span>
                            <span class="choice-label">Accès Protégé</span>
                            <span class="choice-desc">Réceptionniste — Gérez les réservations, les clients et les logements.</span>
                            <a href="/login" class="choice-action">Se Connecter →</a>
                        </div>

                        <!-- Carte 2 : Accès Direct -->
                        <div class="choice-card">
                            <div class="card-glow"></div>
                            <span class="choice-number">02</span>
                            <span class="choice-label">Accès Direct</span>
                            <span class="choice-desc">Pointage — Enregistrez votre arrivée ou votre départ en un clic, sans identification préalable.</span>
                            <a href="/pointage" class="choice-action">Ouvrir la Pointeuse →</a>
                        </div>

                        <!-- Carte 3 : Rapports -->
                        <div class="choice-card">
                            <div class="card-glow"></div>
                            <span class="choice-number">03</span>
                            <span class="choice-label">Rapports</span>
                            <span class="choice-desc">Générez et consultez les rapports d'activité, de réservation et de performance.</span>
                            <a href="/rapport" class="choice-action">Voir les Rapports →</a>
                        </div>
                    </div>
                </div>

                <button class="carousel-btn next" onclick="moveCarousel(1)">›</button>
            </div>

            <div class="carousel-dots">
                <span class="dot active" onclick="goToSlide(0)"></span>
                <span class="dot" onclick="goToSlide(1)"></span>
                <span class="dot" onclick="goToSlide(2)"></span>
            </div>
        </div>
    </main>

    <script>
        let currentSlide = 0;
        const track = document.getElementById('carouselTrack');
        const dots = document.querySelectorAll('.dot');
        const totalSlides = document.querySelectorAll('.choice-card').length;

        function updateCarousel() {
            const offset = -currentSlide * 100;
            track.style.transform = `translateX(${offset}%)`;
            
            dots.forEach((dot, index) => {
                dot.classList.toggle('active', index === currentSlide);
            });
        }

        function moveCarousel(direction) {
            currentSlide = (currentSlide + direction + totalSlides) % totalSlides;
            updateCarousel();
        }

        function goToSlide(index) {
            currentSlide = index;
            updateCarousel();
        }

        // Auto-play
        let autoPlay = setInterval(() => moveCarousel(1), 5000);

        // Pause auto-play au survol
        const wrapper = document.querySelector('.carousel-wrapper');
        wrapper.addEventListener('mouseenter', () => clearInterval(autoPlay));
        wrapper.addEventListener('mouseleave', () => {
            autoPlay = setInterval(() => moveCarousel(1), 5000);
        });
    </script>
</body>
</html>