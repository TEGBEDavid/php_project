<?php
session_start();
require_once 'includes/db.php';

// Variables pour la gestion des messages
$errors = [];
$success_message = '';
$form_data = [];

// Générer token CSRF
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Vérifier le token CSRF
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $errors[] = "Erreur de sécurité. Veuillez réessayer.";
    } else {
        
        // Récupérer et nettoyer les données
        $name = isset($_POST['name']) ? trim($_POST['name']) : '';
        $email = isset($_POST['email']) ? trim($_POST['email']) : '';
        $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
        $subject = isset($_POST['subject']) ? trim($_POST['subject']) : '';
        $message = isset($_POST['message']) ? trim($_POST['message']) : '';
        
        // Sauvegarder les données pour réaffichage
        $form_data = compact('name', 'email', 'phone', 'subject', 'message');
        
        // Validation du nom
        if (empty($name)) {
            $errors[] = "Le nom est requis.";
        } elseif (strlen($name) < 3) {
            $errors[] = "Le nom doit contenir au moins 3 caractères.";
        } elseif (strlen($name) > 100) {
            $errors[] = "Le nom ne doit pas dépasser 100 caractères.";
        }
        
        // Validation de l'email
        if (empty($email)) {
            $errors[] = "L'email est requis.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Veuillez entrer une adresse email valide.";
        }
        
        // Validation du téléphone
        if (!empty($phone)) {
            $phone_clean = preg_replace('/[^0-9+\-\s]/', '', $phone);
            if (strlen($phone_clean) < 10) {
                $errors[] = "Le numéro de téléphone n'est pas valide.";
            }
        }
        
        // Validation du sujet
        if (empty($subject)) {
            $errors[] = "Le sujet est requis.";
        } elseif (strlen($subject) < 3) {
            $errors[] = "Le sujet doit contenir au moins 3 caractères.";
        } elseif (strlen($subject) > 150) {
            $errors[] = "Le sujet ne doit pas dépasser 150 caractères.";
        }
        
        // Validation du message
        if (empty($message)) {
            $errors[] = "Le message est requis.";
        } elseif (strlen($message) < 10) {
            $errors[] = "Le message doit contenir au moins 10 caractères.";
        } elseif (strlen($message) > 5000) {
            $errors[] = "Le message ne doit pas dépasser 5000 caractères.";
        }
        
        // Si pas d'erreurs, traiter le formulaire
        if (empty($errors)) {
            
            // Préparer le contenu de l'email
            $email_subject = "LOGEMENT+ - Message de contact: " . $subject;
            $email_headers = "MIME-Version: 1.0\r\n";
            $email_headers .= "Content-type: text/html; charset=UTF-8\r\n";
            $email_headers .= "From: " . filter_var($email, FILTER_SANITIZE_EMAIL) . "\r\n";
            $email_headers .= "Reply-To: " . filter_var($email, FILTER_SANITIZE_EMAIL) . "\r\n";
            
            // Corps de l'email en HTML
            $email_body = "
            <html>
            <head>
                <style>
                    body { font-family: Arial, sans-serif; color: #333; }
                    .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                    .header { background-color: #2c3e50; color: white; padding: 20px; border-radius: 5px 5px 0 0; }
                    .content { background-color: #f9f9f9; padding: 20px; border: 1px solid #ddd; }
                    .info-row { margin-bottom: 15px; }
                    .label { font-weight: bold; color: #2c3e50; }
                    .message-box { background-color: white; padding: 15px; border-left: 4px solid #3498db; margin-top: 15px; }
                    .footer { background-color: #ecf0f1; padding: 15px; text-align: center; font-size: 12px; color: #666; }
                </style>
            </head>
            <body>
                <div class='container'>
                    <div class='header'>
                        <h2>Nouveau message de contact</h2>
                    </div>
                    <div class='content'>
                        <div class='info-row'>
                            <span class='label'>Nom:</span> " . htmlspecialchars($name) . "
                        </div>
                        <div class='info-row'>
                            <span class='label'>Email:</span> <a href='mailto:" . htmlspecialchars($email) . "'>" . htmlspecialchars($email) . "</a>
                        </div>";
            
            if (!empty($phone)) {
                $email_body .= "
                        <div class='info-row'>
                            <span class='label'>Téléphone:</span> " . htmlspecialchars($phone) . "
                        </div>";
            }
            
            $email_body .= "
                        <div class='info-row'>
                            <span class='label'>Sujet:</span> " . htmlspecialchars($subject) . "
                        </div>
                        <div class='message-box'>
                            <span class='label'>Message:</span><br><br>
                            " . nl2br(htmlspecialchars($message)) . "
                        </div>
                    </div>
                    <div class='footer'>
                        <p>Message reçu le " . date('d/m/Y à H:i:s') . "</p>
                    </div>
                </div>
            </body>
            </html>";
            
            // Adresse email de destination (à modifier)
            $to_email = "contact@logement-platform.com"; // À configurer
            
            // Envoi de l'email
            if (mail($to_email, $email_subject, $email_body, $email_headers)) {
                
                // Sauvegarder le message en base de données (optionnel)
                $stmt = $conn->prepare("INSERT INTO messages (name, email, phone, subject, message, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
                
                if ($stmt) {
                    $stmt->bind_param("sssss", $name, $email, $phone, $subject, $message);
                    $stmt->execute();
                    $stmt->close();
                }
                
                $success_message = "✓ Votre message a été envoyé avec succès! Nous vous répondrons dans les meilleurs délais.";
                $form_data = []; // Réinitialiser le formulaire
            } else {
                $errors[] = "Erreur lors de l'envoi du message. Veuillez réessayer plus tard.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nous Contacter - LOGEMENT+</title>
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
            color: #333;
            background-color: #f8f9fa;
        }
        
        .contact-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            padding: 60px 20px;
            text-align: center;
            margin-bottom: 50px;
        }
        
        .contact-header h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 15px;
        }
        
        .contact-header p {
            font-size: 1.1rem;
            opacity: 0.95;
        }
        
        .contact-container {
            max-width: 900px;
            margin: 0 auto;
            padding: 0 20px 50px;
        }
        
        .contact-content {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 40px;
            align-items: start;
        }
        
        @media (max-width: 768px) {
            .contact-content {
                grid-template-columns: 1fr;
            }
            
            .contact-header h1 {
                font-size: 1.8rem;
            }
        }
        
        .contact-info {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            height: fit-content;
        }
        
        .info-item {
            margin-bottom: 25px;
            display: flex;
            align-items: start;
        }
        
        .info-item:last-child {
            margin-bottom: 0;
        }
        
        .info-icon {
            font-size: 1.5rem;
            color: var(--secondary-color);
            width: 40px;
            min-width: 40px;
            margin-right: 15px;
            text-align: center;
            padding-top: 3px;
        }
        
        .info-content h5 {
            color: var(--primary-color);
            font-weight: 600;
            margin-bottom: 5px;
            font-size: 0.95rem;
        }
        
        .info-content p {
            margin: 0;
            color: #666;
            font-size: 0.9rem;
            line-height: 1.5;
        }
        
        .contact-form {
            background: white;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: var(--primary-color);
            font-weight: 600;
            font-size: 0.95rem;
        }
        
        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-family: inherit;
            font-size: 0.95rem;
            transition: border-color 0.3s, box-shadow 0.3s;
        }
        
        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: var(--secondary-color);
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
        }
        
        .form-group textarea {
            resize: vertical;
            min-height: 150px;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        
        @media (max-width: 576px) {
            .form-row {
                grid-template-columns: 1fr;
            }
        }
        
        .char-count {
            font-size: 0.8rem;
            color: #999;
            margin-top: 5px;
            text-align: right;
        }
        
        .alert {
            border: none;
            border-radius: 5px;
            padding: 15px;
            margin-bottom: 25px;
            animation: slideIn 0.3s ease;
        }
        
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border-left: 4px solid var(--success-color);
        }
        
        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            border-left: 4px solid var(--danger-color);
        }
        
        .alert-danger ul {
            margin: 5px 0 0 20px;
            padding: 0;
        }
        
        .alert-danger li {
            margin-bottom: 5px;
        }
        
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .btn-submit {
            background: linear-gradient(135deg, var(--secondary-color) 0%, #2980b9 100%);
            color: white;
            padding: 12px 40px;
            border: none;
            border-radius: 5px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
            width: 100%;
            font-size: 1rem;
        }
        
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(52, 152, 219, 0.4);
            color: white;
        }
        
        .btn-submit:active {
            transform: translateY(0);
        }
        
        .form-group.required label::after {
            content: " *";
            color: var(--danger-color);
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <nav class="navbar navbar-expand-lg navbar-dark" style="background-color: var(--primary-color);">
            <div class="container-fluid">
                <a class="navbar-brand" href="index.php">
                    <i class="fas fa-home"></i> LOGEMENT+
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item"><a class="nav-link" href="index.php">Accueil</a></li>
                        <li class="nav-item"><a class="nav-link" href="dashboard.php">Annonces</a></li>
                        <li class="nav-item"><a class="nav-link active" href="contact.php">Contact</a></li>
                        <?php if(isset($_SESSION['user_id'])): ?>
                            <li class="nav-item"><a class="nav-link" href="reservation.php">Réservations</a></li>
                            <li class="nav-item"><a class="nav-link" href="logout.php">Déconnexion</a></li>
                        <?php else: ?>
                            <li class="nav-item"><a class="nav-link" href="login.php">Connexion</a></li>
                            <li class="nav-item"><a class="nav-link" href="register.php">S'inscrire</a></li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <!-- Contact Header -->
    <div class="contact-header">
        <h1>Nous Contacter</h1>
        <p>Avez-vous une question? Contactez-nous, nous serons ravi de vous aider!</p>
    </div>

    <!-- Contact Section -->
    <div class="contact-container">
        <div class="contact-content">
            <!-- Contact Information -->
            <div class="contact-info">
                <h3 style="color: var(--primary-color); margin-bottom: 30px; font-weight: 700;">Informations</h3>
                
                <div class="info-item">
                    <div class="info-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div class="info-content">
                        <h5>Adresse</h5>
                        <p>123, Rue de la République<br>75001 Paris, France</p>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-icon">
                        <i class="fas fa-phone"></i>
                    </div>
                    <div class="info-content">
                        <h5>Téléphone</h5>
                        <p><a href="tel:+33123456789" style="color: var(--secondary-color); text-decoration: none;">+33 1 23 45 67 89</a></p>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="info-content">
                        <h5>Email</h5>
                        <p><a href="mailto:contact@logement-platform.com" style="color: var(--secondary-color); text-decoration: none;">contact@logement-platform.com</a></p>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="info-content">
                        <h5>Horaires</h5>
                        <p>Lun - Ven: 09:00 - 18:00<br>Sam: 10:00 - 16:00<br>Dim: Fermé</p>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="contact-form">
                <h3 style="color: var(--primary-color); margin-bottom: 30px; font-weight: 700;">Formulaire de Contact</h3>
                
                <!-- Messages d'erreur -->
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <strong><i class="fas fa-exclamation-circle"></i> Erreurs détectées:</strong>
                        <ul>
                            <?php foreach ($errors as $error): ?>
                                <li><?php echo htmlspecialchars($error); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
                
                <!-- Message de succès -->
                <?php if (!empty($success_message)): ?>
                    <div class="alert alert-success">
                        <?php echo $success_message; ?>
                    </div>
                <?php endif; ?>
                
                <!-- Formulaire -->
                <form method="POST" action="contact.php" id="contactForm" novalidate>
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
                    
                    <div class="form-row">
                        <div class="form-group required">
                            <label for="name">Nom Complet</label>
                            <input 
                                type="text" 
                                id="name" 
                                name="name" 
                                placeholder="Jean Dupont"
                                value="<?php echo htmlspecialchars($form_data['name'] ?? ''); ?>"
                                required
                            >
                        </div>
                        
                        <div class="form-group required">
                            <label for="email">Adresse Email</label>
                            <input 
                                type="email" 
                                id="email" 
                                name="email" 
                                placeholder="votre.email@exemple.com"
                                value="<?php echo htmlspecialchars($form_data['email'] ?? ''); ?>"
                                required
                            >
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="phone">Téléphone</label>
                            <input 
                                type="tel" 
                                id="phone" 
                                name="phone" 
                                placeholder="+33 1 23 45 67 89"
                                value="<?php echo htmlspecialchars($form_data['phone'] ?? ''); ?>"
                            >
                        </div>
                        
                        <div class="form-group required">
                            <label for="subject">Sujet</label>
                            <input 
                                type="text" 
                                id="subject" 
                                name="subject" 
                                placeholder="Objet de votre message"
                                value="<?php echo htmlspecialchars($form_data['subject'] ?? ''); ?>"
                                maxlength="150"
                                required
                            >
                        </div>
                    </div>
                    
                    <div class="form-group required">
                        <label for="message">Message</label>
                        <textarea 
                            id="message" 
                            name="message" 
                            placeholder="Veuillez entrer votre message détaillé ici..."
                            maxlength="5000"
                            required
                        ><?php echo htmlspecialchars($form_data['message'] ?? ''); ?></textarea>
                        <div class="char-count">
                            <span id="charCount">0</span>/5000 caractères
                        </div>
                    </div>
                    
                    <button type="submit" class="btn-submit">
                        <i class="fas fa-paper-plane"></i> Envoyer le Message
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer style="background-color: var(--primary-color); color: white; padding: 40px 0; margin-top: 80px;">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h5 style="font-weight: 700;">LOGEMENT+</h5>
                    <p>Votre plateforme de confiance pour trouver votre logement idéal.</p>
                </div>
                <div class="col-md-4 mb-4">
                    <h5 style="font-weight: 700;">Liens Rapides</h5>
                    <ul style="list-style: none; padding: 0;">
                        <li><a href="index.php" style="color: #ecf0f1; text-decoration: none;">Accueil</a></li>
                        <li><a href="dashboard.php" style="color: #ecf0f1; text-decoration: none;">Annonces</a></li>
                        <li><a href="contact.php" style="color: #ecf0f1; text-decoration: none;">Contact</a></li>
                    </ul>
                </div>
                <div class="col-md-4 mb-4">
                    <h5 style="font-weight: 700;">Nous Suivre</h5>
                    <div>
                        <a href="#" style="color: #ecf0f1; margin-right: 15px;"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" style="color: #ecf0f1; margin-right: 15px;"><i class="fab fa-twitter"></i></a>
                        <a href="#" style="color: #ecf0f1; margin-right: 15px;"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
            </div>
            <hr style="border-color: rgba(255,255,255,0.2);">
            <div class="text-center">
                <p style="margin: 0; opacity: 0.9;">&copy; 2026 LOGEMENT+. Tous droits réservés.</p>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Compteur de caractères pour le message
        const messageInput = document.getElementById('message');
        const charCount = document.getElementById('charCount');
        
        messageInput.addEventListener('input', function() {
            charCount.textContent = this.value.length;
        });
        
        // Validation du formulaire avant envoi
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            const name = document.getElementById('name').value.trim();
            const email = document.getElementById('email').value.trim();
            const subject = document.getElementById('subject').value.trim();
            const message = document.getElementById('message').value.trim();
            
            if (!name || !email || !subject || !message) {
                e.preventDefault();
                alert('Veuillez remplir tous les champs obligatoires.');
                return false;
            }
        });
    </script>
</body>
</html>
