<?php 
session_start();
require_once 'includes/db.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LOGEMENT+ - Plateforme de Recherche de Logement</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
            --success-color: #27ae60;
            --danger-color: #e74c3c;
            --light-bg: #ecf0f1;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f8f9fa;
        }
        
        /* Navbar */
        .navbar {
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 15px 0;
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: var(--primary-color) !important;
        }
        
        .navbar-brand i {
            color: var(--secondary-color);
            margin-right: 8px;
        }
        
        /* Hero Section */
        .hero {
            height: 80vh;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            position: relative;
            overflow: hidden;
        }
        
        .hero::before {
            content: '';
            position: absolute;
            width: 400px;
            height: 400px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
            top: -50px;
            right: -50px;
        }
        
        .hero::after {
            content: '';
            position: absolute;
            width: 300px;
            height: 300px;
            background: rgba(255,255,255,0.05);
            border-radius: 50%;
            bottom: -30px;
            left: -30px;
        }
        
        .hero-content {
            position: relative;
            z-index: 1;
            animation: fadeInUp 0.8s ease;
        }
        
        .hero h1 {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }
        
        .hero p {
            font-size: 1.3rem;
            margin-bottom: 40px;
            opacity: 0.95;
        }
        
        /* Search Box */
        .search-box {
            background: white;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            margin-top: -50px;
            position: relative;
            z-index: 2;
            max-width: 800px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .search-group {
            margin-bottom: 0;
        }
        
        .search-group label {
            color: var(--primary-color);
            font-weight: 600;
            margin-bottom: 8px;
        }
        
        .search-group input,
        .search-group select {
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 0.95rem;
        }
        
        .search-group input:focus,
        .search-group select:focus {
            border-color: var(--secondary-color);
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
        }
        
        .btn-search {
            background: linear-gradient(135deg, var(--secondary-color) 0%, #2980b9 100%);
            color: white;
            padding: 12px 40px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s;
            width: 100%;
            margin-top: 20px;
        }
        
        .btn-search:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(52, 152, 219, 0.4);
            color: white;
        }
        
        /* Sections */
        .section {
            padding: 80px 0;
        }
        
        .section-title {
            text-align: center;
            margin-bottom: 50px;
        }
        
        .section-title h2 {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 15px;
        }
        
        .section-title p {
            font-size: 1.1rem;
            color: #666;
        }
        
        /* Property Cards */
        .property-card {
            border: none;
            border-radius: 12px;
            overflow: hidden;
            transition: all 0.3s;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        
        .property-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.2);
        }
        
        .property-card img {
            height: 250px;
            object-fit: cover;
        }
        
        .property-card-body {
            flex: 1;
            padding: 20px;
            display: flex;
            flex-direction: column;
        }
        
        .property-title {
            font-weight: 600;
            color: var(--primary-color);
            margin-bottom: 10px;
        }
        
        .property-location {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 15px;
        }
        
        .property-features {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-bottom: 15px;
            font-size: 0.9rem;
            color: #666;
        }
        
        .feature-item {
            display: flex;
            align-items: center;
        }
        
        .feature-item i {
            color: var(--secondary-color);
            margin-right: 8px;
            width: 20px;
        }
        
        .property-price {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--secondary-color);
            margin-bottom: 15px;
        }
        
        .btn-view {
            background: var(--secondary-color);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            transition: all 0.3s;
            text-align: center;
            margin-top: auto;
        }
        
        .btn-view:hover {
            background: #2980b9;
            color: white;
        }
        
        /* Stats Section */
        .stats-section {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            padding: 60px 0;
        }
        
        .stat-item {
            text-align: center;
        }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 10px;
        }
        
        .stat-label {
            font-size: 1.1rem;
        }
        
        /* Footer */
        .footer {
            background: var(--primary-color);
            color: white;
            padding: 40px 0 20px;
        }
        
        .footer h5 {
            font-weight: 700;
            margin-bottom: 20px;
        }
        
        .footer a {
            color: #ecf0f1;
            text-decoration: none;
            transition: color 0.3s;
        }
        
        .footer a:hover {
            color: var(--secondary-color);
        }
        
        .footer ul {
            list-style: none;
            padding: 0;
        }
        
        .footer li {
            margin-bottom: 10px;
        }
        
        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        .property-card {
            animation: fadeIn 0.6s ease;
        }
        
        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2rem;
            }
            
            .hero p {
                font-size: 1rem;
            }
            
            .section-title h2 {
                font-size: 1.8rem;
            }
            
            .search-box {
                margin-top: -30px;
                padding: 25px;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light fixed-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-home"></i> LOGEMENT+
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php">Accueil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="dashboard.php">Annonces</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="contact.php">Contact</a>
                    </li>
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="reservation.php">Réservations</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="logout.php">Déconnexion</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="login.php">Connexion</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="register.php">S'inscrire</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero" style="margin-top: 60px; position: relative;">
        <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner rounded-4 overflow-hidden shadow-lg">
                <div class="carousel-item active">
                    <img src="https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?auto=format&fit=crop&w=1400&q=80" class="d-block w-100" alt="Maison spacieuse">
                    <div class="carousel-caption d-none d-md-block text-start" style="bottom: 40px; left: 40px; right: auto; text-shadow: 2px 2px 12px rgba(0,0,0,0.5);">
                        <span class="badge bg-primary mb-3">Maison</span>
                        <h1 style="font-size: 3rem; font-weight: 700;">Trouvez Votre Logement Idéal</h1>
                        <p style="font-size: 1.2rem; max-width: 600px;">Découvrez des centaines d'annonces immobilières de qualité, du studio moderne à la maison familiale.</p>
                    </div>
                </div>
                <div class="carousel-item">
                    <img src="https://images.unsplash.com/photo-1494526585095-c41746248156?auto=format&fit=crop&w=1400&q=80" class="d-block w-100" alt="Appartement moderne">
                    <div class="carousel-caption d-none d-md-block text-start" style="bottom: 40px; left: 40px; right: auto; text-shadow: 2px 2px 12px rgba(0,0,0,0.5);">
                        <span class="badge bg-primary mb-3">Appartement</span>
                        <h1 style="font-size: 3rem; font-weight: 700;">Un appartement qui vous ressemble</h1>
                        <p style="font-size: 1.2rem; max-width: 600px;">Parcourez des annonces de studios et appartements soigneusement sélectionnés.</p>
                    </div>
                </div>
                <div class="carousel-item">
                    <img src="https://images.unsplash.com/photo-1570129477492-45c003edd2be?auto=format&fit=crop&w=1400&q=80" class="d-block w-100" alt="Studio lumineux">
                    <div class="carousel-caption d-none d-md-block text-start" style="bottom: 40px; left: 40px; right: auto; text-shadow: 2px 2px 12px rgba(0,0,0,0.5);">
                        <span class="badge bg-primary mb-3">Studio</span>
                        <h1 style="font-size: 3rem; font-weight: 700;">Studio lumineux et cosy</h1>
                        <p style="font-size: 1.2rem; max-width: 600px;">Trouvez votre prochain chez-vous dans nos offres triées sur le volet.</p>
                    </div>
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Précédent</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Suivant</span>
            </button>
        </div>
    </section>

    <!-- Search Section -->
    <section class="container" style="margin-top: -50px; margin-bottom: 80px; position: relative; z-index: 10;">
        <div class="search-box">
            <form method="GET" action="dashboard.php">
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <div class="search-group">
                            <label for="location">Localisation</label>
                            <input type="text" class="form-control" id="location" name="location" placeholder="Ville ou quartier...">
                        </div>
                    </div>
                    <div class="col-md-6 mb-4">
                        <div class="search-group">
                            <label for="property_type">Type de bien</label>
                            <select class="form-select" id="property_type" name="property_type">
                                <option value="">Tous les types</option>
                                <option value="appartement">Appartement</option>
                                <option value="maison">Maison</option>
                                <option value="studio">Studio</option>
                                <option value="t2">T2</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <div class="search-group">
                            <label for="min_price">Prix Minimum</label>
                            <input type="number" class="form-control" id="min_price" name="min_price" placeholder="Ex: 500">
                        </div>
                    </div>
                    <div class="col-md-6 mb-4">
                        <div class="search-group">
                            <label for="max_price">Prix Maximum</label>
                            <input type="number" class="form-control" id="max_price" name="max_price" placeholder="Ex: 2000">
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn-search">
                    <i class="fas fa-search"></i> Rechercher
                </button>
            </form>
        </div>
    </section>

    <!-- Featured Properties Section -->
    <section class="section">
        <div class="container">
            <div class="section-title">
                <h2>Annonces en Vedette</h2>
                <p>Les meilleures propriétés disponibles actuellement</p>
            </div>
            <div class="row">
                <!-- Property Card 1 -->
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card property-card">
                        <div style="position: relative; overflow: hidden;">
                            <img src="https://images.unsplash.com/photo-1494526585095-c41746248156?auto=format&fit=crop&w=1200&q=80" class="card-img-top" alt="Appartement moderne">
                            <span style="position: absolute; top: 15px; right: 15px; background: var(--secondary-color); color: white; padding: 8px 15px; border-radius: 20px; font-weight: 600;">À louer</span>
                        </div>
                        <div class="property-card-body">
                            <h5 class="property-title">Appartement 2 Pièces Centre-Ville</h5>
                            <p class="property-location"><i class="fas fa-map-marker-alt"></i> Paris 15ème</p>
                            <div class="property-features">
                                <div class="feature-item"><i class="fas fa-door-open"></i> 2 Pièces</div>
                                <div class="feature-item"><i class="fas fa-ruler-combined"></i> 55 m²</div>
                                <div class="feature-item"><i class="fas fa-bath"></i> 1 SdB</div>
                                <div class="feature-item"><i class="fas fa-check-circle"></i> Meublé</div>
                            </div>
                            <div class="property-price">850€/mois</div>
                            <a href="dashboard.php" class="btn-view">Voir Détails</a>
                        </div>
                    </div>
                </div>

                <!-- Property Card 2 -->
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card property-card">
                        <div style="position: relative; overflow: hidden;">
                            <img src="https://images.unsplash.com/photo-1570129477492-45c003edd2be?auto=format&fit=crop&w=1200&q=80" class="card-img-top" alt="Studio lumineux">
                            <span style="position: absolute; top: 15px; right: 15px; background: var(--secondary-color); color: white; padding: 8px 15px; border-radius: 20px; font-weight: 600;">À louer</span>
                        </div>
                        <div class="property-card-body">
                            <h5 class="property-title">Studio Lumineux avec Vue</h5>
                            <p class="property-location"><i class="fas fa-map-marker-alt"></i> Paris 5ème</p>
                            <div class="property-features">
                                <div class="feature-item"><i class="fas fa-door-open"></i> Studio</div>
                                <div class="feature-item"><i class="fas fa-ruler-combined"></i> 25 m²</div>
                                <div class="feature-item"><i class="fas fa-bath"></i> SdB</div>
                                <div class="feature-item"><i class="fas fa-check-circle"></i> Meublé</div>
                            </div>
                            <div class="property-price">650€/mois</div>
                            <a href="dashboard.php" class="btn-view">Voir Détails</a>
                        </div>
                    </div>
                </div>

                <!-- Property Card 3 -->
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card property-card">
                        <div style="position: relative; overflow: hidden;">
                            <img src="https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?auto=format&fit=crop&w=1200&q=80" class="card-img-top" alt="Maison spacieuse">
                            <span style="position: absolute; top: 15px; right: 15px; background: var(--secondary-color); color: white; padding: 8px 15px; border-radius: 20px; font-weight: 600;">À louer</span>
                        </div>
                        <div class="property-card-body">
                            <h5 class="property-title">Maison 4 Pièces avec Jardin</h5>
                            <p class="property-location"><i class="fas fa-map-marker-alt"></i> Banlieue Est</p>
                            <div class="property-features">
                                <div class="feature-item"><i class="fas fa-door-open"></i> 4 Pièces</div>
                                <div class="feature-item"><i class="fas fa-ruler-combined"></i> 120 m²</div>
                                <div class="feature-item"><i class="fas fa-bath"></i> 2 SdB</div>
                                <div class="feature-item"><i class="fas fa-leaf"></i> Jardin</div>
                            </div>
                            <div class="property-price">1500€/mois</div>
                            <a href="dashboard.php" class="btn-view">Voir Détails</a>
                        </div>
                    </div>
                </div>
            </div>
            <div style="text-align: center; margin-top: 40px;">
                <a href="dashboard.php" class="btn btn-lg" style="background: var(--secondary-color); color: white; border: none;">
                    <i class="fas fa-th-large"></i> Voir Toutes les Annonces
                </a>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container">
            <div class="row">
                <div class="col-md-3 col-sm-6 stat-item mb-4">
                    <div class="stat-number">1,250+</div>
                    <div class="stat-label">Propriétés Disponibles</div>
                </div>
                <div class="col-md-3 col-sm-6 stat-item mb-4">
                    <div class="stat-number">5,000+</div>
                    <div class="stat-label">Utilisateurs Satisfaits</div>
                </div>
                <div class="col-md-3 col-sm-6 stat-item mb-4">
                    <div class="stat-number">2,300+</div>
                    <div class="stat-label">Réservations Confirmées</div>
                </div>
                <div class="col-md-3 col-sm-6 stat-item mb-4">
                    <div class="stat-number">24/7</div>
                    <div class="stat-label">Support Client</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="section">
        <div class="container">
            <div class="section-title">
                <h2>Pourquoi Nous Choisir?</h2>
                <p>Les avantages de notre plateforme</p>
            </div>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div style="text-align: center; padding: 30px;">
                        <i class="fas fa-search fa-3x" style="color: var(--secondary-color); margin-bottom: 20px;"></i>
                        <h5 style="color: var(--primary-color); font-weight: 700; margin-bottom: 15px;">Recherche Facile</h5>
                        <p style="color: #666;">Trouvez rapidement le logement qui correspond à vos critères</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div style="text-align: center; padding: 30px;">
                        <i class="fas fa-shield-alt fa-3x" style="color: var(--secondary-color); margin-bottom: 20px;"></i>
                        <h5 style="color: var(--primary-color); font-weight: 700; margin-bottom: 15px;">100% Sécurisé</h5>
                        <p style="color: #666;">Vos données personnelles sont protégées et confidentielles</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div style="text-align: center; padding: 30px;">
                        <i class="fas fa-handshake fa-3x" style="color: var(--secondary-color); margin-bottom: 20px;"></i>
                        <h5 style="color: var(--primary-color); font-weight: 700; margin-bottom: 15px;">Partenaires Fiables</h5>
                        <p style="color: #666;">Nous travaillons avec des propriétaires vérifiés et de confiance</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section style="background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%); padding: 60px 0; color: white; text-align: center;">
        <div class="container">
            <h2 style="font-size: 2.2rem; font-weight: 700; margin-bottom: 20px;">Prêt à Commencer?</h2>
            <p style="font-size: 1.1rem; margin-bottom: 30px; opacity: 0.95;">Créez un compte gratuit et explorez nos meilleures propriétés</p>
            <a href="register.php" class="btn btn-light btn-lg" style="font-weight: 600;">
                <i class="fas fa-user-plus"></i> S'Inscrire Maintenant
            </a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h5><i class="fas fa-home"></i> LOGEMENT+</h5>
                    <p>Votre plateforme de confiance pour trouver votre logement idéal.</p>
                </div>
                <div class="col-md-4 mb-4">
                    <h5>Liens Rapides</h5>
                    <ul>
                        <li><a href="index.php">Accueil</a></li>
                        <li><a href="dashboard.php">Annonces</a></li>
                        <li><a href="contact.php">Contact</a></li>
                    </ul>
                </div>
                <div class="col-md-4 mb-4">
                    <h5>Nous Suivre</h5>
                    <div style="margin-top: 15px;">
                        <a href="#" style="font-size: 1.3rem; margin-right: 15px;"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" style="font-size: 1.3rem; margin-right: 15px;"><i class="fab fa-twitter"></i></a>
                        <a href="#" style="font-size: 1.3rem; margin-right: 15px;"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
            </div>
            <hr style="border-color: rgba(255,255,255,0.2);">
            <div style="text-align: center; opacity: 0.9;">
                <p>&copy; 2026 LOGEMENT+. Tous droits réservés.</p>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/script.js"></script>
</body>
</html>