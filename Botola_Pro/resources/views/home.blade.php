<!DOCTYPE html>
<html lang="fr" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Botola Pro Connect - Fantasy League, stats en temps réel, boutique officielle">
    <title>Botola Pro Connect - Vivez la Botola Pro comme jamais</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg fixed-top" id="mainNav">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="bi bi-shield-fill-check"></i> Botola Pro Connect
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                    aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a class="nav-link" href="#home">Accueil</a></li>
                    <li class="nav-item"><a class="nav-link" href="#matches">Matchs</a></li>
                    <li class="nav-item"><a class="nav-link" href="#fantasy">Fantasy League</a></li>
                    <li class="nav-item"><a class="nav-link" href="#shop">Boutique</a></li>
                    <li class="nav-item"><a class="nav-link" href="">Classement</a></li>
                </ul>
                <div class="d-flex align-items-center gap-2">

                    <button class="btn btn-login" href="">Connexion</button>
                    <button class="btn btn-register">S'inscrire</button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section" id="home">
        <div class="container hero-content">
            <div class="row align-items-center">
                <div class="col-lg-8 mx-auto text-center">
                    <h1 class="animate__animated animate__fadeInDown">Vivez la Botola Pro comme jamais auparavant</h1>
                    <p class="animate__animated animate__fadeInUp">Fantasy League, stats en temps réel, boutique officielle et communauté de fans</p>
                    <div class="d-flex gap-3 justify-content-center flex-wrap mb-4">
                        <button class="btn btn-primary-green">Rejoindre la Fantasy League</button>
                        <button class="btn btn-outline-white">Voir les matchs du jour</button>
                    </div>
                    <div class="live-ticker">
                        <div class="ticker-content">
                            <span class="ticker-item"><strong>Wydad AC</strong> 2-1 Raja CA <span class="badge bg-danger">LIVE</span></span>
                            <span class="ticker-item"><strong>AS FAR</strong> vs RS Berkane - 20:00</span>
                            <span class="ticker-item"><strong>FUS Rabat</strong> 1-0 Maghreb Fès</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <section class="features-section" id="features">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-trophy-fill"></i>
                        </div>
                        <h3>Fantasy League Marocaine</h3>
                        <p>Créez votre équipe avec 100M MAD de budget. Affrontez vos amis et grimpez au classement national.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-graph-up-arrow"></i>
                        </div>
                        <h3>Stats Temps Réel</h3>
                        <p>Suivez chaque match avec données détaillées, statistiques avancées et analyses post-match.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-cart-fill"></i>
                        </div>
                        <h3>Boutique Officielle</h3>
                        <p>Maillots et produits dérivés de vos clubs favoris. Livraison rapide partout au Maroc.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Live Matches Section -->
    <section class="live-matches-section" id="matches">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">Matchs du Jour <span class="live-indicator"></span></h2>
                <p class="lead">Suivez l'action en direct</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="match-card">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="text-center flex-fill">
                                <div class="team-logo mb-2 mx-auto">WAC</div>
                                <h6 class="mb-0">Wydad AC</h6>
                            </div>
                            <div class="match-score mx-3">2 - 1</div>
                            <div class="text-center flex-fill">
                                <div class="team-logo mb-2 mx-auto">RCA</div>
                                <h6 class="mb-0">Raja CA</h6>
                            </div>
                        </div>
                        <div class="text-center">
                            <span class="match-time">65'</span>
                            <a href="#" class="d-block mt-3 text-decoration-none fw-bold" style="color: var(--primary-red)">Détails du match <i class="bi bi-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="match-card">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="text-center flex-fill">
                                <div class="team-logo mb-2 mx-auto">FAR</div>
                                <h6 class="mb-0">AS FAR</h6>
                            </div>
                            <div class="match-score mx-3">1 - 1</div>
                            <div class="text-center flex-fill">
                                <div class="team-logo mb-2 mx-auto">RSB</div>
                                <h6 class="mb-0">RS Berkane</h6>
                            </div>
                        </div>
                        <div class="text-center">
                            <span class="match-time">78'</span>
                            <a href="#" class="d-block mt-3 text-decoration-none fw-bold" style="color: var(--primary-red)">Détails du match <i class="bi bi-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="match-card">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="text-center flex-fill">
                                <div class="team-logo mb-2 mx-auto">FUS</div>
                                <h6 class="mb-0">FUS Rabat</h6>
                            </div>
                            <div class="match-score mx-3">2 - 0</div>
                            <div class="text-center flex-fill">
                                <div class="team-logo mb-2 mx-auto">MAS</div>
                                <h6 class="mb-0">Maghreb Fès</h6>
                            </div>
                        </div>
                        <div class="text-center">
                            <span class="match-time">90'+2</span>
                            <a href="#" class="d-block mt-3 text-decoration-none fw-bold" style="color: var(--primary-red)">Détails du match <i class="bi bi-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="text-center mt-5">
                <button class="btn btn-outline-white btn-lg">Voir tous les matchs</button>
            </div>
        </div>
    </section>

    <!-- Fantasy League Preview -->
    <section class="fantasy-section" id="fantasy">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <div class="formation-visual">
                        <h3 class="formation-title">Formation 4-4-2</h3>
                        <!-- Goalkeeper -->
                        <div class="player-position" style="left: 50%; transform: translateX(-50%); bottom: 30px;">GK</div>
                        <!-- Defense -->
                        <div class="player-position" style="left: 15%; bottom: 100px;">LB</div>
                        <div class="player-position" style="left: 35%; bottom: 120px;">CB</div>
                        <div class="player-position" style="left: 65%; bottom: 120px;">CB</div>
                        <div class="player-position" style="left: 85%; bottom: 100px;">RB</div>
                        <!-- Midfield -->
                        <div class="player-position" style="left: 15%; bottom: 200px;">LM</div>
                        <div class="player-position" style="left: 38%; bottom: 220px;">CM</div>
                        <div class="player-position" style="left: 62%; bottom: 220px;">CM</div>
                        <div class="player-position" style="left: 85%; bottom: 200px;">RM</div>
                        <!-- Attack -->
                        <div class="player-position" style="left: 35%; bottom: 320px;">ST</div>
                        <div class="player-position" style="left: 65%; bottom: 320px;">ST</div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="fantasy-features">
                        <h2 class="section-title mb-4" style="color: var(--primary-red)">Devenez le meilleur manager</h2>
                        <div class="feature-list-item">
                            <i class="bi bi-check-circle-fill"></i>
                            <span>Budget 100M MAD réaliste basé sur les valeurs réelles</span>
                        </div>
                        <div class="feature-list-item">
                            <i class="bi bi-check-circle-fill"></i>
                            <span>Points automatiques après chaque journée</span>
                        </div>
                        <div class="feature-list-item">
                            <i class="bi bi-check-circle-fill"></i>
                            <span>Transferts hebdomadaires stratégiques</span>
                        </div>
                        <div class="feature-list-item">
                            <i class="bi bi-check-circle-fill"></i>
                            <span>Classements nationaux et ligues privées</span>
                        </div>
                        <button class="btn btn-primary-green btn-lg mt-4">Créer mon équipe maintenant</button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Clubs Showcase -->
    <section class="clubs-section">
        <div class="container">
            <h2 class="section-title text-center mb-2">Tous les clubs de la Botola Pro</h2>
            <p class="text-center lead mb-5" style="opacity: 0.8;">16 équipes, une passion commune</p>
            <div class="club-logo-grid">
                <div class="club-logo">WAC</div>
                <div class="club-logo">RCA</div>
                <div class="club-logo">FAR</div>
                <div class="club-logo">RSB</div>
                <div class="club-logo">FUS</div>
                <div class="club-logo">MAS</div>
                <div class="club-logo">OCS</div>
                <div class="club-logo">MAT</div>
                <div class="club-logo">JSM</div>
                <div class="club-logo">RCAZ</div>
                <div class="club-logo">DHJ</div>
                <div class="club-logo">HUSA</div>
                <div class="club-logo">RBM</div>
                <div class="club-logo">COD</div>
                <div class="club-logo">IRT</div>
                <div class="club-logo">UTS</div>
            </div>
        </div>
    </section>

    <!-- Community Engagement -->
    <section class="community-section">
        <div class="container">
            <h2 class="section-title text-center mb-5" style="color: var(--primary-red)">Participez à la Communauté</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="community-card">
                        <i class="bi bi-trophy community-icon"></i>
                        <h4>Homme du Match</h4>
                        <p>Votez pour le meilleur joueur après chaque rencontre et gagnez des récompenses.</p>
                        <button class="btn btn-outline-danger mt-3">Voter maintenant</button>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="community-card">
                        <i class="bi bi-bar-chart-line community-icon"></i>
                        <h4>Prédictions de Scores</h4>
                        <p>Pronostiquez les résultats et comparez-vous aux autres fans.</p>
                        <button class="btn btn-outline-danger mt-3">Faire une prédiction</button>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="community-card">
                        <i class="bi bi-people community-icon"></i>
                        <h4>Sondages Communautaires</h4>
                        <p>Donnez votre avis sur les débats chauds de la Botola Pro.</p>
                        <button class="btn btn-outline-danger mt-3">Participer</button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Shop Teaser -->
    <section class="shop-section" id="shop">
        <div class="container">
            <h2 class="section-title text-center mb-2">Boutique Officielle</h2>
            <p class="text-center lead mb-5" style="opacity: 0.9;">Affichez vos couleurs avec fierté</p>
            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <div class="product-card">
                        <div class="product-image">
                            <i class="bi bi-bag-fill"></i>
                        </div>
                        <div class="product-info">
                            <h5>Maillot Wydad AC 2024/25</h5>
                            <p class="text-muted mb-2">Domicile</p>
                            <div class="product-price">599 MAD</div>
                            <button class="btn btn-primary-green w-100 mt-3">Acheter</button>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="product-card">
                        <div class="product-image">
                            <i class="bi bi-balloon-fill"></i>
                        </div>
                        <div class="product-info">
                            <h5>Écharpe Raja CA</h5>
                            <p class="text-muted mb-2">Edition Spéciale</p>
                            <div class="product-price">149 MAD</div>
                            <button class="btn btn-primary-green w-100 mt-3">Acheter</button>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="product-card">
                        <div class="product-image">
                            <i class="bi bi-cap-fill"></i>
                        </div>
                        <div class="product-info">
                            <h5>Casquette AS FAR</h5>
                            <p class="text-muted mb-2">Snapback</p>
                            <div class="product-price">199 MAD</div>
                            <button class="btn btn-primary-green w-100 mt-3">Acheter</button>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="product-card">
                        <div class="product-image">
                            <i class="bi bi-tag-fill"></i>
                        </div>
                        <div class="product-info">
                            <h5>T-shirt Union Touarga</h5>
                            <p class="text-muted mb-2">100% Cotton</p>
                            <div class="product-price">249 MAD</div>
                            <button class="btn btn-primary-green w-100 mt-3">Acheter</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="text-center mt-5">
                <button class="btn btn-primary-green btn-lg">Découvrir la boutique</button>
            </div>
        </div>
    </section>

    <!-- Statistics Bar -->
    <section class="stats-section">
        <div class="container">
            <div class="row">
                <div class="col-md-3 col-6">
                    <div class="stat-item">
                        <span class="stat-number">50,000+</span>
                        <span class="stat-label">Fans inscrits</span>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-item">
                        <span class="stat-number">16</span>
                        <span class="stat-label">Clubs</span>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-item">
                        <span class="stat-number">240+</span>
                        <span class="stat-label">Joueurs fantasy</span>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-item">
                        <span class="stat-number">10,000+</span>
                        <span class="stat-label">Matchs analysés</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="testimonials-section">
        <div class="container">
            <h2 class="section-title text-center mb-5" style="color: var(--primary-red)">Ce que disent nos fans</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="testimonial-card">
                        <div class="testimonial-avatar">A</div>
                        <p class="testimonial-text">"La meilleure plateforme pour suivre la Botola! Les stats en direct sont incroyables et la fantasy league est super addictive."</p>
                        <p class="testimonial-author">Ahmed - Casablanca</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="testimonial-card">
                        <div class="testimonial-avatar">Y</div>
                        <p class="testimonial-text">"J'ai enfin battu mes amis à la fantasy league grâce aux statistiques détaillées. Interface claire et intuitive!"</p>
                        <p class="testimonial-author">Youssef - Rabat</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="testimonial-card">
                        <div class="testimonial-avatar">K</div>
                        <p class="testimonial-text">"Les maillots officiels livrés en 48h! Qualité authentique et service client au top. Je recommande!"</p>
                        <p class="testimonial-author">Karim - Marrakech</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Newsletter -->
    <section class="newsletter-section">
        <div class="container">
            <div class="text-center mb-4">
                <h2 class="section-title mb-3">Ne manquez aucune action</h2>
                <p class="lead">Recevez les compos, blessures et résultats directement dans votre boîte mail</p>
            </div>
            <form class="newsletter-form">
                <div class="input-group input-group-lg">
                    <input type="email" class="form-control" placeholder="Votre adresse email" aria-label="Email">
                    <button class="btn" type="submit">S'inscrire</button>
                </div>
            </form>
        </div>
    </section>


    <footer class="footer">

        <div class="partner-section">
            <div class="container">
                <h3 class="partner-title">PARTENAIRE</h3>
                <div class="partner-logo-container">
                    <div class="partner-logo">
                        <div class="inwi-logo">inwi</div>
                    </div>
                </div>
            </div>
        </div>


        <div class="footer-info">
            <div class="container">
                <div class="row">
                    <div class="col-lg-2 col-md-4 col-6 mb-3">
                        <h6 class="footer-info-title">TÉLÉPHONE</h6>
                        <p class="footer-info-text">+212 537 540 600</p>
                    </div>
                    <div class="col-lg-2 col-md-4 col-6 mb-3">
                        <h6 class="footer-info-title">FAX</h6>
                        <p class="footer-info-text">+212 537 671 070</p>
                    </div>
                    <div class="col-lg-4 col-md-4 col-12 mb-3">
                        <h6 class="footer-info-title">ADRESSE</h6>
                        <p class="footer-info-text">Siège de la FRMF. Complexe Mohammed VI, Route de Meknès – Maamoura – Salé Al Jadida.</p>
                    </div>
                    <div class="col-lg-2 col-md-6 col-6 mb-3">
                        <h6 class="footer-info-title">ADRESSE EMAIL</h6>
                        <p class="footer-info-text">contact@frmf.ma<br>support@frmf.ma</p>
                    </div>
                    <div class="col-lg-2 col-md-6 col-6 mb-3">
                        <h6 class="footer-info-title">NUMÉRO VERT</h6>
                        <p class="footer-info-text">+212 801 008 266</p>
                    </div>
                </div>
            </div>
        </div>


        <div class="footer-bottom-frmf">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <p class="copyright-text">2025 FÉDÉRATION ROYALE MAROCAINE DE FOOTBALL | TOUS DROITS RÉSERVÉS ©</p>
                    </div>
                    <div class="col-md-4 text-md-end">
                        <div class="social-icons-frmf">
                            <a href="#" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                            <a href="#" aria-label="Twitter"><i class="bi bi-twitter"></i></a>
                            <a href="#" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                            <a href="#" aria-label="YouTube"><i class="bi bi-youtube"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
