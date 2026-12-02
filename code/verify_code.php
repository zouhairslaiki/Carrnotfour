<?php
include('connect.php');
include('security.php');
secureSessionStart();
setSecurityHeaders();

if (!isset($_SESSION['pending_registration']) || !isset($_SESSION['pending_verification_email'])) {
    header("Location: login.php");
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !verifyCSRFToken($_POST['csrf_token'])) {
        $error = "Requête invalide. Veuillez réessayer.";
    } else {
        $code = sanitizeInput($_POST['code']);
        $registration_data = $_SESSION['pending_registration'];
    
        if (empty($code)) {
            $error = "Veuillez entrer le code de vérification.";
        } else {
            if ($registration_data['code_expires_at'] < time()) {
                $error = "Le code a expiré. Veuillez vous réinscrire.";
            }
            elseif ($registration_data['verification_code'] !== $code) {
                $error = "Code incorrect. Veuillez réessayer.";
            }
            else {
                try {
                    $stmt = $pdo->prepare("INSERT INTO user (USERNAME, LOGIN, PWD, PHONE, email_verified, verified_at, language, dark_mode, country, currency) VALUES (?, ?, ?, ?, 1, NOW(), ?, 0, ?, ?)");
                    $stmt->execute([
                        $registration_data['username'],
                        $registration_data['login'],
                        $registration_data['pwd'],
                        $registration_data['phone'] ?? '',
                        $registration_data['language'],
                        $registration_data['country'] ?? 'FR',
                        $registration_data['currency'] ?? 'EUR'
                    ]);
                    
                    $user_id = $pdo->lastInsertId();
                    
                    $_SESSION['user_id'] = $user_id;
                    $_SESSION['username'] = $registration_data['username'];
                    $_SESSION['user_login'] = $registration_data['login'];
                    $_SESSION['dark_mode'] = 0;
                    $_SESSION['language'] = $registration_data['language'];
                    $_SESSION['country'] = $registration_data['country'] ?? 'FR';
                    $_SESSION['currency'] = $registration_data['currency'] ?? 'EUR';
                    
                    unset($_SESSION['pending_registration']);
                    unset($_SESSION['pending_verification_email']);
                    unset($_SESSION['verification_code_display']);
                    unset($_SESSION['email_failed']);
                    
                    $success = "verified";
                } catch(PDOException $e) {
                    if ($e->getCode() == 23000) {
                        $error = "Cet email ou nom d'utilisateur est déjà utilisé.";
                    } else {
                        $error = "Erreur de base de données. Veuillez réessayer.";
                    }
                }
            }
        }
    }
}

if (isset($_GET['resend']) && $_GET['resend'] == '1') {
    include('email_functions.php');
    
    $registration_data = $_SESSION['pending_registration'];
    
    $verification_code = generateVerificationCode();
    $code_expires_at = strtotime('+15 minutes');
    
    $_SESSION['pending_registration']['verification_code'] = $verification_code;
    $_SESSION['pending_registration']['code_expires_at'] = $code_expires_at;
    
    $emailSent = sendVerificationCode(
        $registration_data['login'], 
        $registration_data['username'], 
        $verification_code
    );
    
    if ($emailSent) {
        $success = "Un nouveau code a été envoyé à votre email.";
    } else {
        $_SESSION['verification_code_display'] = $verification_code;
        $_SESSION['email_failed'] = true;
        $success = "Nouveau code généré: " . $verification_code;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vérification Email - CarrNotFour</title>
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
            max-width: 500px;
            width: 100%;
            padding: 40px;
            text-align: center;
        }

        .icon {
            font-size: 4rem;
            margin-bottom: 20px;
        }

        h1 {
            color: #333;
            margin-bottom: 10px;
            font-size: 2rem;
        }

        .subtitle {
            color: #666;
            margin-bottom: 30px;
            font-size: 1rem;
            line-height: 1.6;
        }

        .email-display {
            background: #f0f9ff;
            border-left: 4px solid #0ea5e9;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: 600;
            color: #0c4a6e;
        }

        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }

        label {
            display: block;
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
        }

        input[type="text"] {
            width: 100%;
            padding: 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 1.5rem;
            text-align: center;
            letter-spacing: 8px;
            font-family: 'Courier New', monospace;
            font-weight: bold;
            transition: all 0.3s;
        }

        input[type="text"]:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .submit-btn {
            width: 100%;
            padding: 15px;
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
            border-left: 4px solid #dc2626;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid #22c55e;
        }

        .info-box {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 15px;
            border-radius: 8px;
            margin: 20px 0;
            text-align: left;
            font-size: 0.9rem;
        }

        .info-box ul {
            margin: 10px 0 0 20px;
            padding: 0;
        }

        .links {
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
            height: 1px;
            background: linear-gradient(90deg, transparent, #ddd, transparent);
            margin: 20px 0;
        }

        @media (max-width: 600px) {
            .container {
                padding: 30px 20px;
            }

            h1 {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <?php if ($success === 'verified'): ?>
        <div class="icon">✅</div>
        <h1>Email Vérifié!</h1>
        <p class="subtitle">Votre compte a été activé avec succès. Vous êtes maintenant connecté.</p>
        
        <div class="success">
            <strong>Félicitations!</strong> Vous pouvez maintenant profiter de tous nos services.
        </div>
        
        <a href="clientcat.php" class="submit-btn" style="display: inline-block; text-decoration: none;">
            🛍️ Commencer vos achats
        </a>
        
    <?php else: ?>
        <div class="icon">📧</div>
        <h1>Vérifiez votre Email</h1>
        <p class="subtitle">Nous avons envoyé un code de vérification à:</p>
        
        <div class="email-display">
            <?= htmlspecialchars($_SESSION['pending_verification_email']) ?>
        </div>

        <?php if (isset($_SESSION['email_failed']) && $_SESSION['email_failed']): ?>
        <div class="error" style="margin: 20px 0;">
            <strong>⚠️ Email non envoyé / Email not sent</strong><br>
            L'email n'a pas pu être envoyé. Veuillez configurer SMTP dans email_functions.php<br>
            The email could not be sent. Please configure SMTP in email_functions.php
        </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['verification_code_display'])): ?>
        <div class="success" style="margin: 20px 0;">
            <strong>🔧 Mode Test / Test Mode:</strong><br>
            Votre code de vérification est / Your verification code is:<br>
            <span style="font-size: 2rem; font-weight: bold; letter-spacing: 5px; font-family: 'Courier New', monospace;">
                <?= htmlspecialchars($_SESSION['verification_code_display']) ?>
            </span>
        </div>
        <?php endif; ?>

        <?php if (!empty($error)): ?>
            <div class="error"><?= htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <?php if (!empty($success) && $success !== 'verified'): ?>
            <div class="success"><?= htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <form method="POST">
            <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
            
            <div class="form-group">
                <label for="code">🔑 Code de Vérification (6 chiffres)</label>
                <input type="text" id="code" name="code" placeholder="000000" maxlength="6" pattern="[0-9]{6}" required autofocus>
            </div>

            <button type="submit" class="submit-btn">✅ Vérifier mon compte</button>
        </form>

        <div class="info-box">
            <strong>💡 Conseils:</strong>
            <ul>
                <li>✓ Le code contient 6 chiffres</li>
                <li>✓ Valide pendant 15 minutes</li>
                <li>✓ Vérifiez votre dossier spam/courrier indésirable</li>
            </ul>
        </div>

        <div class="divider"></div>

        <div class="links">
            <a href="?resend=1">📧 Renvoyer le code</a>
            &nbsp;•&nbsp;
            <a href="login.php">← Retour à la connexion</a>
        </div>
    <?php endif; ?>
</div>

<script src="theme-language.js"></script>
</body>
</html>
