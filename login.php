<?php
session_start();
require_once 'includes/db.php';

$error = '';
$success = '';
$email = '';

if (isset($_SESSION['success_message'])) {
    $success = $_SESSION['success_message'];
    unset($_SESSION['success_message']);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $error = 'Veuillez renseigner votre email et votre mot de passe.';
    } else {
        $stmt = $conn->prepare('SELECT id, password FROM users WHERE email = ? LIMIT 1');
        if ($stmt) {
            $stmt->bind_param('s', $email);
            $stmt->execute();
            $result = $stmt->get_result();
            $user = $result->fetch_assoc();
            $stmt->close();

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                header('Location: dashboard.php');
                exit;
            }
        }
        $error = 'Email ou mot de passe incorrect.';
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - LOGEMENT+</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body {
            min-height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #1f3a72 0%, #274b7a 45%, #3498db 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #fff;
        }
        
        .login-box {
            width: 100%;
            max-width: 420px;
            background: rgba(255,255,255,0.12);
            backdrop-filter: blur(18px);
            border: 1px solid rgba(255,255,255,0.18);
            border-radius: 24px;
            padding: 36px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.25);
        }
        
        .login-box h2 {
            margin-bottom: 25px;
            font-weight: 700;
            letter-spacing: 0.4px;
        }
        
        .form-control {
            border-radius: 12px;
            border: 1px solid rgba(255,255,255,0.25);
            background: rgba(255,255,255,0.15);
            color: #fff;
            box-shadow: inset 0 1px 3px rgba(255,255,255,0.08);
        }
        
        .form-control::placeholder {
            color: rgba(255,255,255,0.75);
        }
        
        .form-control:focus {
            background: rgba(255,255,255,0.22);
            border-color: rgba(255,255,255,0.45);
            color: #fff;
            box-shadow: 0 0 0 4px rgba(255,255,255,0.08);
        }
        
        .btn-primary {
            background: #ff8c42;
            border: none;
            border-radius: 12px;
            padding: 12px 18px;
            font-weight: 600;
        }
        
        .btn-primary:hover {
            background: #ff9f54;
        }
        
        .text-muted a {
            color: #dde7f5;
            text-decoration: none;
            font-weight: 600;
        }
        
        .text-muted a:hover {
            color: #fff;
            text-decoration: underline;
        }
        
        .alert {
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 0, 0, 0.2);
            color: #f8d7da;
        }
        
        .logo {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-bottom: 30px;
        }

        .logo .fa-home {
            font-size: 1.3rem;
            color: #ffcb6b;
        }
    </style>
</head>
<body>
    <div class="login-box">
        <div class="logo">
            <i class="fas fa-home"></i>
            <div>
                <h2>LOGEMENT+</h2>
                <p style="margin:0; font-size:0.95rem; color:#dce6f5;">Connexion à votre espace</p>
            </div>
        </div>

        <?php if (!empty($success)) : ?>
            <div class="alert" style="border-color: rgba(40, 167, 69, 0.4); background-color: rgba(40, 167, 69, 0.12); color: #d4edda; margin-bottom: 1.5rem;">
                <?php echo htmlspecialchars($success); ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($error)) : ?>
            <div class="alert alert-danger mb-4">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <div class="mb-3">
                <input type="email" name="email" class="form-control" placeholder="Adresse Email" value="<?php echo htmlspecialchars($email); ?>" required>
            </div>
            <div class="mb-3">
                <input type="password" name="password" class="form-control" placeholder="Mot de passe" required>
            </div>
            <button type="submit" name="login" class="btn btn-primary w-100 mb-3">Se connecter</button>
        </form>

        <p class="text-center text-muted mb-0">Pas encore inscrit ? <a href="register.php">Créer un compte</a></p>
    </div>
</body>
</html>