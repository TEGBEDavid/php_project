<?php
session_start();
require_once 'includes/db.php';

$errors = [];
$form_data = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {
    $first_name = isset($_POST['first_name']) ? trim($_POST['first_name']) : '';
    $last_name = isset($_POST['last_name']) ? trim($_POST['last_name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    $confirm_password = isset($_POST['confirm_password']) ? $_POST['confirm_password'] : '';
    $role = isset($_POST['role']) ? $_POST['role'] : 'locataire';

    $form_data = compact('first_name', 'last_name', 'email', 'phone', 'role');

    if (empty($first_name)) {
        $errors[] = 'Le prénom est requis.';
    } elseif (strlen($first_name) < 2) {
        $errors[] = 'Le prénom doit contenir au moins 2 caractères.';
    }

    if (empty($last_name)) {
        $errors[] = 'Le nom est requis.';
    } elseif (strlen($last_name) < 2) {
        $errors[] = 'Le nom doit contenir au moins 2 caractères.';
    }

    if (empty($email)) {
        $errors[] = 'L\'email est requis.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Veuillez entrer une adresse email valide.';
    }

    if (!empty($email) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $check_email = $conn->prepare('SELECT id FROM users WHERE email = ?');
        if ($check_email) {
            $check_email->bind_param('s', $email);
            $check_email->execute();
            $result = $check_email->get_result();
            if ($result && $result->num_rows > 0) {
                $errors[] = 'Cet email est déjà utilisé. Veuillez en utiliser un autre.';
            }
            $check_email->close();
        }
    }

    if (!empty($phone)) {
        $phone_clean = preg_replace('/[^0-9+\-\s]/', '', $phone);
        if (strlen($phone_clean) < 10) {
            $errors[] = 'Le numéro de téléphone n\'est pas valide.';
        }
    }

    if (empty($password)) {
        $errors[] = 'Le mot de passe est requis.';
    } elseif (strlen($password) < 6) {
        $errors[] = 'Le mot de passe doit contenir au moins 6 caractères.';
    }

    if ($password !== $confirm_password) {
        $errors[] = 'Les mots de passe ne correspondent pas.';
    }

    if (!in_array($role, ['locataire', 'proprietaire'])) {
        $errors[] = 'Rôle invalide.';
    }

    $photo_filename = '';
    if (!empty($_FILES['photo']['name'])) {
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
        $max_size = 5 * 1024 * 1024;

        $file_name = $_FILES['photo']['name'];
        $file_tmp = $_FILES['photo']['tmp_name'];
        $file_size = $_FILES['photo']['size'];
        $file_error = $_FILES['photo']['error'];

        if ($file_error !== UPLOAD_ERR_OK) {
            $errors[] = 'Erreur lors de l\'upload du fichier. Code erreur: ' . $file_error;
        } else {
            if ($file_size > $max_size) {
                $errors[] = 'Le fichier est trop volumineux. Taille maximale: 5MB.';
            } else {
                $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
                if (!in_array($file_ext, $allowed_extensions)) {
                    $errors[] = 'Type de fichier non autorisé. Formats acceptés: JPG, PNG, GIF.';
                } else {
                    $unique_filename = 'user_' . time() . '_' . bin2hex(random_bytes(5)) . '.' . $file_ext;
                    $upload_path = 'assets/images/' . $unique_filename;

                    if (!move_uploaded_file($file_tmp, $upload_path)) {
                        $errors[] = 'Impossible de télécharger le fichier. Veuillez réessayer.';
                    } else {
                        $photo_filename = $unique_filename;
                    }
                }
            }
        }
    }

    if (empty($errors)) {
        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare('INSERT INTO users (first_name, last_name, email, phone, password, role, profile_photo) VALUES (?, ?, ?, ?, ?, ?, ?)');
        if ($stmt) {
            $stmt->bind_param('sssssss', $first_name, $last_name, $email, $phone, $password_hash, $role, $photo_filename);
            if ($stmt->execute()) {
                $_SESSION['success_message'] = 'Inscription réussie! Vous pouvez maintenant vous connecter.';
                header('Location: login.php');
                exit;
            }
            $errors[] = 'Erreur lors de l\'inscription. Veuillez réessayer.';
            $stmt->close();
        } else {
            $errors[] = 'Erreur de préparation de la requête: ' . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>S'inscrire - LOGEMENT+</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
            --danger-color: #e74c3c;
            --success-color: #27ae60;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .register-container {
            width: 100%;
            max-width: 500px;
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }
        
        .register-header {
            text-align: center;
            margin-bottom: 40px;
        }
        
        .register-header h1 {
            color: var(--primary-color);
            font-weight: 700;
            font-size: 1.8rem;
            margin-bottom: 10px;
        }
        
        .register-header p {
            color: #666;
            font-size: 0.95rem;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            color: var(--primary-color);
            font-weight: 600;
            margin-bottom: 8px;
            font-size: 0.9rem;
        }
        
        .form-group input,
        .form-group select {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 0.95rem;
            transition: border-color 0.3s;
        }
        
        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: var(--secondary-color);
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        
        @media (max-width: 500px) {
            .form-row {
                grid-template-columns: 1fr;
            }
            
            .register-container {
                padding: 25px;
            }
        }
        
        .alert {
            border: none;
            border-radius: 8px;
            padding: 12px 15px;
            margin-bottom: 25px;
            animation: slideIn 0.3s ease;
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
            font-size: 0.9rem;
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
        
        .btn-register {
            background: linear-gradient(135deg, var(--secondary-color) 0%, #2980b9 100%);
            color: white;
            padding: 12px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            width: 100%;
            transition: all 0.3s;
            margin-top: 10px;
        }
        
        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(52, 152, 219, 0.4);
            color: white;
        }
        
        .login-link {
            text-align: center;
            margin-top: 20px;
            color: #666;
        }
        
        .login-link a {
            color: var(--secondary-color);
            text-decoration: none;
            font-weight: 600;
        }
        
        .login-link a:hover {
            text-decoration: underline;
        }
        
        .file-label {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
            border: 2px dashed #ddd;
            border-radius: 8px;
            background: #f9f9f9;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .file-label:hover {
            border-color: var(--secondary-color);
            background: #f0f8ff;
        }
        
        .file-label input[type="file"] {
            display: none;
        }
        
        .form-group.required label::after {
            content: " *";
            color: var(--danger-color);
        }
    </style>
</head>
<body>
    <div class="register-container">
        <div class="register-header">
            <h1><i class="fas fa-home"></i> LOGEMENT+</h1>
            <p>Créer un nouveau compte</p>
        </div>
        
        <!-- Afficher les erreurs -->
        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <strong><i class="fas fa-exclamation-circle"></i> Erreurs:</strong>
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        
        <!-- Formulaire d'inscription -->
        <form method="POST" action="register.php" enctype="multipart/form-data" id="registerForm">
            <div class="form-row">
                <div class="form-group required">
                    <label for="first_name">Prénom</label>
                    <input 
                        type="text" 
                        id="first_name" 
                        name="first_name" 
                        placeholder="Jean"
                        value="<?php echo htmlspecialchars($form_data['first_name'] ?? ''); ?>"
                        required
                    >
                </div>
                
                <div class="form-group required">
                    <label for="last_name">Nom</label>
                    <input 
                        type="text" 
                        id="last_name" 
                        name="last_name" 
                        placeholder="Dupont"
                        value="<?php echo htmlspecialchars($form_data['last_name'] ?? ''); ?>"
                        required
                    >
                </div>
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
                <label for="password">Mot de passe</label>
                <input 
                    type="password" 
                    id="password" 
                    name="password" 
                    placeholder="Au moins 6 caractères"
                    required
                >
            </div>
            
            <div class="form-group required">
                <label for="confirm_password">Confirmer le mot de passe</label>
                <input 
                    type="password" 
                    id="confirm_password" 
                    name="confirm_password" 
                    placeholder="Confirmer votre mot de passe"
                    required
                >
            </div>
            
            <div class="form-group required">
                <label for="role">Type de compte</label>
                <select id="role" name="role" required>
                    <option value="">-- Sélectionner un type --</option>
                    <option value="locataire" <?php echo ($form_data['role'] ?? '') === 'locataire' ? 'selected' : ''; ?>>Locataire</option>
                    <option value="proprietaire" <?php echo ($form_data['role'] ?? '') === 'proprietaire' ? 'selected' : ''; ?>>Propriétaire</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="photo">Photo de Profil</label>
                <label class="file-label" for="photo">
                    <div>
                        <i class="fas fa-cloud-upload-alt" style="font-size: 1.5rem; color: var(--secondary-color); margin-right: 10px;"></i>
                        <div>
                            <p style="margin: 0; font-weight: 600; color: var(--primary-color);">Cliquez pour ajouter une photo</p>
                            <p style="margin: 5px 0 0; font-size: 0.85rem; color: #999;">JPG, PNG ou GIF - Max 5MB</p>
                        </div>
                    </div>
                    <input 
                        type="file" 
                        id="photo" 
                        name="photo" 
                        accept="image/jpeg,image/png,image/gif"
                    >
                </label>
            </div>
            
            <button type="submit" name="register" class="btn-register">
                <i class="fas fa-user-check"></i> S'inscrire
            </button>
            
            <div class="login-link">
                Vous avez déjà un compte? <a href="login.php">Se connecter</a>
            </div>
        </form>
    </div>
    
    <script>
        // Afficher le nom du fichier sélectionné
        document.getElementById('photo').addEventListener('change', function(e) {
            if (this.files.length > 0) {
                const label = this.parentElement;
                label.innerHTML = '<i class="fas fa-check-circle" style="font-size: 1.5rem; color: var(--success-color); margin-right: 10px;"></i> ' + this.files[0].name;
            }
        });
    </script>
</body>
</html>

