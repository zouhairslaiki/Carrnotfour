<?php
include('connect.php');
include('security.php');
secureSessionStart();
setSecurityHeaders();

$error = '';
$login_type = isset($_GET['type']) ? $_GET['type'] : 'user';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !verifyCSRFToken($_POST['csrf_token'])) {
        $error = "Requête invalide. Veuillez réessayer.";
    } else {
        $login = sanitizeInput($_POST['login']);
        $pwd = $_POST['pwd'];
        $type = isset($_POST['type']) ? $_POST['type'] : 'user';
        
        if (!checkRateLimit($login, 5, 900)) {
            $wait_time = ceil(getRateLimitWaitTime($login, 900) / 60);
            $error = "Trop de tentatives. Réessayez dans $wait_time minutes.";
            logSecurityEvent('Rate limit exceeded', ['login' => $login, 'type' => $type]);
        } elseif (empty($login) || empty($pwd)) {
            $error = "Tous les champs sont obligatoires.";
        } else {
            if ($type === 'admin') {
                $stmt = $pdo->prepare("SELECT * FROM admin WHERE LOGIN = ?");
                $stmt->execute([$login]);
                
                if ($stmt->rowCount() > 0) {
                    $admin = $stmt->fetch(PDO::FETCH_ASSOC);
                    
                    $password_valid = false;
                    if (password_verify($pwd, $admin['PWD'])) {
                        $password_valid = true;
                    } elseif ($admin['PWD'] === $pwd) {
                        $password_valid = true;
                        $hashed_pwd = password_hash($pwd, PASSWORD_BCRYPT);
                        $update_stmt = $pdo->prepare("UPDATE admin SET PWD = ? WHERE ID = ?");
                        $update_stmt->execute([$hashed_pwd, $admin['ID']]);
                    }
                    
                    if ($password_valid) {
                        $_SESSION['admin_id'] = $admin['ID'];
                        logSecurityEvent('Admin login success', ['login' => $login]);
                        header("Location: voir_user.php");
                        exit();
                    } else {
                        $error = "❌ Login admin ou mot de passe incorrect.";
                        $login_type = 'admin';
                        logSecurityEvent('Admin login failed', ['login' => $login]);
                    }
                } else {
                    $error = "❌ Login admin ou mot de passe incorrect.";
                    $login_type = 'admin';
                    logSecurityEvent('Admin login failed - user not found', ['login' => $login]);
                }
            } else {
                $stmt = $pdo->prepare("SELECT * FROM user WHERE LOGIN = ?");
                $stmt->execute([$login]);
                
                if ($stmt->rowCount() > 0) {
                    $user = $stmt->fetch(PDO::FETCH_ASSOC);
                    
                    $password_valid = false;
                    if (password_verify($pwd, $user['PWD'])) {
                        $password_valid = true;
                    } elseif ($user['PWD'] === $pwd) {
                        $password_valid = true;
                        $hashed_pwd = password_hash($pwd, PASSWORD_BCRYPT);
                        $update_stmt = $pdo->prepare("UPDATE user SET PWD = ? WHERE IDU = ?");
                        $update_stmt->execute([$hashed_pwd, $user['IDU']]);
                    }
                    
                    if ($password_valid) {
                        $_SESSION['user_id'] = $user['IDU'];
                        $_SESSION['username'] = $user['USERNAME'];
                        $_SESSION['user_login'] = $user['LOGIN'];
                        $_SESSION['dark_mode'] = $user['dark_mode'] ?? 0;
                        $_SESSION['language'] = $user['language'] ?? 'fr';
                        $_SESSION['country'] = $user['country'] ?? 'FR';
                        $_SESSION['currency'] = $user['currency'] ?? 'EUR';
                        logSecurityEvent('User login success', ['login' => $login]);
                        header("Location: clientcat.php");
                        exit();
                    } else {
                        $error = "❌ Login utilisateur ou mot de passe incorrect.";
                        $login_type = 'user';
                        logSecurityEvent('User login failed', ['login' => $login]);
                    }
                } else {
                    $error = "❌ Login utilisateur ou mot de passe incorrect.";
                    $login_type = 'user';
                    logSecurityEvent('User login failed - user not found', ['login' => $login]);
                }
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
    <title>Connexion - CarrNotFour</title>
    <link rel="stylesheet" href="dark-mode.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            max-width: 450px;
            width: 100%;
            padding: 40px;
        }

        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 10px;
            font-size: 2rem;
        }

        .subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 30px;
            font-size: 0.95rem;
        }

        .login-chooser {
            display: flex;
            gap: 10px;
            margin-bottom: 30px;
            background: var(--chooser-bg, #f5f5f5);
            padding: 10px;
            border-radius: 10px;
        }

        .chooser-btn {
            flex: 1;
            padding: 12px;
            border: 2px solid transparent;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            font-size: 0.95rem;
            transition: all 0.3s;
            background: var(--chooser-btn-bg, white);
            color: var(--chooser-btn-text, #666);
        }

        .chooser-btn:hover {
            border-color: #667eea;
            color: #667eea;
        }

        .chooser-btn.active {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border-color: #667eea;
        }

        /* Dark mode support for chooser */
        [data-theme="dark"] .login-chooser {
            --chooser-bg: #1e293b;
        }

        [data-theme="dark"] .chooser-btn {
            --chooser-btn-bg: #334155;
            --chooser-btn-text: #e2e8f0;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
            font-size: 0.95rem;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s;
            font-family: inherit;
        }

        input[type="text"]:focus,
        input[type="password"]:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .submit-btn {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 10px;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
            border-left: 4px solid #dc2626;
        }

        .links {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
            font-size: 0.9rem;
        }

        a {
            color: #667eea;
            text-decoration: none;
            transition: all 0.3s;
        }

        a:hover {
            color: #764ba2;
            text-decoration: underline;
        }

        .divider {
            text-align: center;
            margin: 20px 0;
            color: #999;
            font-size: 0.85rem;
        }

        @media (max-width: 600px) {
            .container {
                padding: 30px 20px;
            }

            h1 {
                font-size: 2rem;
            }

            .login-chooser {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>

    <div class="container">
        <h1>🛍️ CarrNotFour</h1>
        <p class="subtitle">Sign In to Your Account</p>

        <?php if (!empty($error)): ?>
            <div class="error"><?= htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <div class="login-chooser">
            <a href="?type=user" style="text-decoration: none;">
                <button type="button" class="chooser-btn <?= $login_type === 'user' ? 'active' : '' ?>">
                    👤 Client
                </button>
            </a>
            <a href="?type=admin" style="text-decoration: none;">
                <button type="button" class="chooser-btn <?= $login_type === 'admin' ? 'active' : '' ?>">
                    🔑 Admin
                </button>
            </a>
        </div>

        <form method="POST">
            <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
            <input type="hidden" name="type" value="<?= htmlspecialchars($login_type); ?>">

            <div class="form-group">
                <label for="login">📧 Email (Login)</label>
                <input type="text" id="login" name="login" placeholder="Entrez votre email" required autofocus>
            </div>

            <div class="form-group">
                <label for="pwd">🔒 Mot de passe</label>
                <input type="password" id="pwd" name="pwd" placeholder="Entrez votre mot de passe" required>
            </div>

            <button type="submit" class="submit-btn">
                <?= $login_type === 'admin' ? '🔐 Admin Login' : '✨ Se Connecter' ?>
            </button>
        </form>

        <div class="divider">━━━━━━━━━━━━━━━━━━━━━━</div>

        <div class="links">
            <?php if ($login_type === 'user'): ?>
                <a href="sign-up.php">Pas de compte? S'inscrire</a>
            <?php endif; ?>
            <a href="home.html">← Retour accueil</a>
        </div>
    </div>

<script src="theme-language.js"></script>
</body>
</html>
