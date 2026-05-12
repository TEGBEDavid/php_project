<?php
session_start();
include 'includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$proprietaire_id = $_SESSION['user_id'];

// Récupération des informations du propriétaire
$user_result = mysqli_query($conn, "SELECT first_name, last_name, email FROM users WHERE id='$proprietaire_id'");
$user = mysqli_fetch_assoc($user_result);

// Récupération des logements
$logements = mysqli_query($conn, "SELECT * FROM logements WHERE proprietaire_id='$proprietaire_id'");
$logement_count = mysqli_num_rows($logements);

// Récupération des demandes de réservation
$demandes = mysqli_query($conn, "
SELECT reservations.*, users.first_name, users.last_name, users.email,
users.phone, users.profile_photo, logements.titre, reservations.date_reservation
FROM reservations
INNER JOIN users ON reservations.user_id = users.id
INNER JOIN logements ON reservations.logement_id = logements.id
WHERE logements.proprietaire_id='$proprietaire_id'
");
$demandes_count = mysqli_num_rows($demandes);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Propriétaire</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        body {
            background: #eef2fb;
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
        }

        .sidebar {
            width: 260px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: linear-gradient(180deg, #0d6efd, #061a3f);
            padding: 25px 20px;
            color: #fff;
            overflow-y: auto;
        }

        .sidebar h2 {
            font-size: 1.8rem;
            margin-bottom: 35px;
            text-align: center;
        }

        .sidebar a {
            display: block;
            color: #fff;
            padding: 12px 18px;
            margin-bottom: 12px;
            text-decoration: none;
            border-radius: 12px;
            transition: background 0.25s ease;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: rgba(255, 255, 255, 0.14);
        }

        .content {
            margin-left: 280px;
            padding: 28px 30px;
        }

        .card-box {
            border: none;
            border-radius: 22px;
            box-shadow: 0 18px 50px rgba(15, 23, 60, 0.06);
            background: #fff;
        }

        .card-box .card-body {
            padding: 28px;
        }

        .table thead {
            background: #f8f9ff;
        }

        .table th,
        .table td {
            vertical-align: middle;
        }

        .small-text {
            font-size: 0.95rem;
            color: #6c757d;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>Mon Dashboard</h2>
        <a class="active" href="dashboard.php"><i class="fa-solid fa-gauge me-2"></i> Tableau de bord</a>
        <a href="index.php"><i class="fa-solid fa-house me-2"></i> Accueil</a>
        <a href="contact.php"><i class="fa-solid fa-envelope me-2"></i> Contact</a>
        <a href="annonce.php"><i class="fa-solid fa-user me-2"></i> Annonce</a>
        <a href="logout.php"><i class="fa-solid fa-arrow-right-from-bracket me-2"></i> Déconnexion</a>
    </div>

    <div class="content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="mb-1">Bienvenue, <?php echo htmlspecialchars($user['first_name'] ?? 'Propriétaire'); ?> !</h1>
                <p class="small-text">Voici un aperçu de vos annonces et demandes de réservation.</p>
            </div>
            <div>
                <a href="index.php" class="btn btn-outline-primary btn-sm"><i class="fa-solid fa-arrow-left"></i> Retour au site</a>
            </div>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-md-6 col-xl-4">
                <div class="card card-box">
                    <div class="card-body">
                        <h5 class="card-title">Annonces publiées</h5>
                        <p class="display-6 mb-0"><?php echo $logement_count; ?></p>
                        <p class="small-text mt-1">Nombre de logements disponibles sur votre espace.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-4">
                <div class="card card-box">
                    <div class="card-body">
                        <h5 class="card-title">Demandes reçues</h5>
                        <p class="display-6 mb-0"><?php echo $demandes_count; ?></p>
                        <p class="small-text mt-1">Demandes de réservation en attente de traitement.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-12 col-xl-4">
                <div class="card card-box">
                    <div class="card-body">
                        <h5 class="card-title">Votre email</h5>
                        <p class="mb-0"><?php echo htmlspecialchars($user['email'] ?? 'Non renseigné'); ?></p>
                        <p class="small-text mt-1">Restez informé pour chaque nouvelle réservation.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row gy-4">
            <div class="col-12">
                <div class="card card-box">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <h5 class="card-title mb-0">Mes annonces</h5>
                                <p class="small-text mb-0">Vos logements publiés</p>
                            </div>
                            <span class="badge bg-primary py-2 px-3"><?php echo $logement_count; ?> annonces</span>
                        </div>

                        <?php if ($logement_count > 0): ?>
                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead>
                                        <tr>
                                            <th>Titre</th>
                                            <th>Ville</th>
                                            <th>Prix</th>
                                            <th>Statut</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($logement = mysqli_fetch_assoc($logements)): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($logement['titre']); ?></td>
                                                <td><?php echo htmlspecialchars($logement['ville']); ?></td>
                                                <td><?php echo htmlspecialchars($logement['prix']); ?> €</td>
                                                <td><span class="badge bg-success">Actif</span></td>
                                            </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <p class="mb-0">Vous n'avez encore aucune annonce. Créez votre première annonce depuis votre espace propriétaire.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="card card-box">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <h5 class="card-title mb-0">Demandes de réservation</h5>
                                <p class="small-text mb-0">Dernières demandes de vos voyageurs</p>
                            </div>
                            <span class="badge bg-warning text-dark py-2 px-3"><?php echo $demandes_count; ?> demandes</span>
                        </div>

                        <?php if ($demandes_count > 0): ?>
                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead>
                                        <tr>
                                            <th>Logement</th>
                                            <th>Voyageur</th>
                                            <th>Email</th>
                                            <th>Téléphone</th>
                                            <th>Date de réservation</th>
                                            <th>Statut</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($demande = mysqli_fetch_assoc($demandes)): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($demande['titre']); ?></td>
                                                <td><?php echo htmlspecialchars($demande['first_name'] . ' ' . $demande['last_name']); ?></td>
                                                <td><?php echo htmlspecialchars($demande['email']); ?></td>
                                                <td><?php echo htmlspecialchars($demande['phone']); ?></td>
                                                <td><?php echo htmlspecialchars($demande['date_reservation'] ?? '-'); ?></td>
                                                <td><?php echo htmlspecialchars($demande['statut'] ?? '-'); ?></td>
                                            </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <p class="mb-0">Aucune demande de réservation pour le moment. Vos voyageurs seront affichés ici dès qu'ils réserveront.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
