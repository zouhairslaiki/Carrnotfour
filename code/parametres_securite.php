<?php
include('connect.php');
include('translations.php');
include('security.php');
secureSessionStart();
setSecurityHeaders();

if (!isset($_SESSION['user_id'])) {
    header("Location: Carrnotfour/code/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = '';

$stmt = $pdo->prepare("SELECT * FROM user WHERE IDU = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verify CSRF token
    if (!isset($_POST['csrf_token']) || !verifyCSRFToken($_POST['csrf_token'])) {
        $message = "Requête invalide. Veuillez réessayer.";
    } else {
        $old_pwd = $_POST['old_pwd'];
        $new_pwd = $_POST['new_pwd'];
        $confirm_pwd = $_POST['confirm_pwd'];

    $old_pwd_valid = false;
    if (password_verify($old_pwd, $user['PWD'])) {
        $old_pwd_valid = true;
    } elseif ($old_pwd === $user['PWD']) {
        $old_pwd_valid = true;
    }
    
    if (!$old_pwd_valid) {
        $message = t('incorrect_password');
    } elseif (empty($new_pwd) || empty($confirm_pwd)) {
        $message = t('required_fields');
    } elseif ($new_pwd !== $confirm_pwd) {
        $message = t('passwords_not_match');
    } elseif (strlen($new_pwd) < 8) {
        $message = "Le mot de passe doit contenir au moins 8 caractères.";
    } else {
        $hashed_pwd = password_hash($new_pwd, PASSWORD_BCRYPT);
        
        $update = $pdo->prepare("UPDATE user SET PWD = ? WHERE IDU = ?");
        $update->execute([$hashed_pwd, $user_id]);
        logSecurityEvent('Password changed', ['user_id' => $user_id]);
        $message = "✓ " . t('password_updated');
    }
    }
}
?>

<!DOCTYPE html>
<html lang="<?= isset($_SESSION['language']) ? $_SESSION['language'] : 'fr' ?>" data-theme="<?= isset($_SESSION['dark_mode']) && $_SESSION['dark_mode'] == 1 ? 'dark' : 'light' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paramètres de Sécurité - CarrNotFour</title>
    <link rel="stylesheet" href="Carrnotfour/code/dark-mode.css">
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
            color: #333;
        }

        .navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            position: sticky;
            top: 0;
            z-index: 100;
            flex-wrap: wrap;
            gap: 15px;
        }

        .navbar h1 {
            font-size: 1.8rem;
            margin: 0;
        }

        .nav-links {
            display: flex;
            gap: 15px;
            align-items: center;
            flex-wrap: wrap;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            padding: 8px 16px;
            border-radius: 6px;
            transition: all 0.3s;
            font-weight: 500;
            font-size: 0.95rem;
        }

        .nav-links a:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
        }

        .form-container {
            max-width: 600px;
            margin: 50px auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            border-left: 5px solid #667eea;
        }

        .form-container h2 {
            color: #667eea;
            margin-bottom: 25px;
            text-align: center;
        }

        .section {
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #f0f0f0;
        }

        .section:last-child {
            border-bottom: none;
        }

        .section h3 {
            color: #333;
            margin-bottom: 15px;
            font-size: 18px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
        }

        .form-group input {
            width: 100%;
            padding: 12px;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.3s;
        }

        .form-group input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .message {
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
            font-weight: 500;
        }

        .message.success {
            background: #d1fae5;
            color: #065f46;
        }

        .message.error {
            background: #fee2e2;
            color: #7f1d1d;
        }

        .password-tip {
            background: #f3f4f6;
            padding: 12px;
            border-radius: 8px;
            margin-top: 10px;
            font-size: 0.85rem;
            color: #666;
            border-left: 4px solid #667eea;
        }

        .button-group {
            display: flex;
            gap: 10px;
            justify-content: center;
            margin-top: 30px;
        }

        .btn {
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s;
            text-decoration: none;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        }

        .btn-secondary {
            background: #6b7280;
            color: white;
        }

        .btn-secondary:hover {
            background: #5a6370;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h1>🛒 CarrNotFour</h1>
        <div class="nav-links">
            <a href="profil.php">← <?= t('view_profile') ?></a>
        </div>
    </div>

    <div class="form-container">
        <h2>🔒 <?= t('security_settings') ?></h2>

        <?php if ($message): ?>
            <div class="message <?php echo strpos($message, '✓') !== false ? 'success' : 'error'; ?>">
                <?= htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
            
            <div class="section">
                <h3>🔐 <?= t('change_password') ?></h3>

                <div class="form-group">
                    <label for="old_pwd"><?= t('current_password') ?></label>
                    <input type="password" id="old_pwd" name="old_pwd" required>
                </div>

                <div class="form-group">
                    <label for="new_pwd"><?= t('new_password') ?></label>
                    <input type="password" id="new_pwd" name="new_pwd" required>
                </div>

                <div class="form-group">
                    <label for="confirm_pwd"><?= t('confirm_password') ?></label>
                    <input type="password" id="confirm_pwd" name="confirm_pwd" required>
                </div>
            </div>

            <div class="security-tips">
                <strong>💡 <?= t('security_tips_title') ?>:</strong>
                <ul style="margin: 10px 0; padding-left: 20px;">
                    <li><?= t('security_tip_1') ?></li>
                    <li><?= t('security_tip_2') ?></li>
                    <li><?= t('security_tip_3') ?></li>
                    <li><?= t('security_tip_4') ?></li>
                </ul>
            </div>

            <div class="button-group">
                <button type="submit" class="btn btn-primary"><?= t('update_password') ?></button>
                <a href="Carrnotfour/code/clientcat.php" class="btn btn-secondary"><?= t('back') ?></a>
            </div>
        </form>
    </div>
<script src="Carrnotfour/code/theme-language.js"></script>
<script>
    <?php if (isset($_SESSION['dark_mode']) && $_SESSION['dark_mode'] == 1): ?>
        localStorage.setItem('theme', 'dark');
    <?php endif; ?>
    
    <?php if (isset($_SESSION['language'])): ?>
        localStorage.setItem('language', '<?= $_SESSION['language'] ?>');
    <?php endif; ?>
</script>
</body>
</html>
