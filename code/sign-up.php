<?php
include('connect.php');
include('email_functions.php');
include('countries_currencies.php');
include('security.php');
secureSessionStart();
setSecurityHeaders();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !verifyCSRFToken($_POST['csrf_token'])) {
        $error = "Requête invalide. Veuillez réessayer.";
    } else {
        $username = sanitizeInput($_POST['username']);
        $login = sanitizeInput($_POST['login']);
        $pwd = $_POST['pwd'];
        $confirm_pwd = $_POST['confirm_pwd'];
        $language = $_POST['language'] ?? 'fr';
        $country = $_POST['country'] ?? 'FR';
        $phone = sanitizeInput($_POST['phone'] ?? '');
    
    $countries = getCountriesWithCurrencies();
    $currency = $countries[$country]['currency'] ?? 'EUR';
    
    $_SESSION['form_data'] = [
        'username' => $username,
        'login' => $login,
        'language' => $language,
        'country' => $country,
        'phone' => $phone
    ];

    if (empty($username) || empty($login) || empty($pwd) || empty($confirm_pwd) || empty($phone)) {
        $error = "Tous les champs sont obligatoires.";
    } 
    elseif (!filter_var($login, FILTER_VALIDATE_EMAIL)) {
        $error = "Format d'email invalide.";
    }
    else {
        $stmt = $pdo->prepare("SELECT * FROM user WHERE USERNAME = ?");
        $stmt->execute([$username]);
        if ($stmt->rowCount() > 0 ) {
            $error = "Ce nom d'utilisateur est déjà utilisé.";
        } 
        else {
            $stmt = $pdo->prepare("SELECT * FROM user WHERE LOGIN = ?");
            $stmt->execute([$login]);
            if ($stmt->rowCount() > 0 ) {
                $error = "Cet email est déjà utilisé.";
            } 
            elseif ($pwd !== $confirm_pwd) {
                $error = "Les mots de passe ne correspondent pas.";
            } 
            elseif (strlen($pwd) < 8) {
                $error = "Le mot de passe doit contenir au moins 8 caractères.";
            }
            else {
                $hashed_password = password_hash($pwd, PASSWORD_BCRYPT);
                
                $verification_code = generateVerificationCode();
                $code_expires_at = strtotime('+15 minutes');
                
                $_SESSION['pending_registration'] = [
                    'username' => $username,
                    'login' => $login,
                    'pwd' => $hashed_password,
                    'phone' => $phone,
                    'language' => $language,
                    'country' => $country,
                    'currency' => $currency,
                    'verification_code' => $verification_code,
                    'code_expires_at' => $code_expires_at
                ];
                
                $_SESSION['pending_verification_email'] = $login;
                
                $emailSent = sendVerificationCode($login, $username, $verification_code);
                
                unset($_SESSION['form_data']);
                
                if ($emailSent) {
                    header("Location: verify_code.php");
                    exit();
                } else {
                    $_SESSION['verification_code_display'] = $verification_code;
                    $_SESSION['email_failed'] = true;
                    header("Location: verify_code.php");
                    exit();
                }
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
    <title>Inscription - CarrNotFour</title>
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
        input[type="password"],
        input[type="tel"],
        select {
            width: 100%;
            padding: 12px;
            border: 2px solid var(--input-border, #e0e0e0);
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s;
            font-family: inherit;
            background: var(--input-bg, #ffffff);
            color: var(--text-primary, #333);
            box-sizing: border-box;
        }

        input[type="text"]:focus,
        input[type="password"]:focus,
        input[type="tel"]:focus,
        select:focus {
            outline: none;
            border-color: var(--bg-gradient-start, #667eea);
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .password-requirements {
            background: #f0f9ff;
            border-left: 4px solid #0ea5e9;
            padding: 10px;
            border-radius: 6px;
            margin-top: 8px;
            font-size: 0.8rem;
            color: #0c4a6e;
        }

        .password-requirements ul {
            margin: 8px 0 0 20px;
            padding: 0;
        }

        .password-requirements li {
            margin: 4px 0;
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
            margin-top: 15px;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
        }

        .submit-btn:active {
            transform: translateY(0);
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
            border-left: 4px solid #dc2626;
            font-weight: 500;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
            border-left: 4px solid #22c55e;
            font-weight: 500;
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

            .subtitle {
                font-size: 0.85rem;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <h1>🛍️ CarrNotFour</h1>
    <p class="subtitle">Create Your Account</p>

    <?php if (isset($error)): ?>
        <div class="error">❌ <?= htmlspecialchars($error); ?></div>
    <?php elseif (isset($success)): ?>
        <div class="success">✅ <?= htmlspecialchars($success); ?></div>
    <?php endif; ?>

    <form action="sign-up.php" method="POST">
        <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
        
        <div class="form-group">
            <label for="username">👤 Nom d'utilisateur</label>
            <input type="text" id="username" name="username" placeholder="Choisissez votre nom d'utilisateur" value="<?= htmlspecialchars($_SESSION['form_data']['username'] ?? '') ?>" required autofocus>
        </div>

        <div class="form-group">
            <label for="login">📧 Email (Login)</label>
            <input type="text" id="login" name="login" placeholder="votre.email@exemple.com" value="<?= htmlspecialchars($_SESSION['form_data']['login'] ?? '') ?>" required>
        </div>

        <div class="form-group">
            <label for="phone">📱 Téléphone / Phone / الهاتف</label>
            <input type="tel" id="phone" name="phone" placeholder="+212 6 XX XX XX XX" value="<?= htmlspecialchars($_SESSION['form_data']['phone'] ?? '') ?>" required>
        </div>

        <div class="form-group">
            <label for="pwd">🔒 Mot de passe</label>
            <div style="position: relative;">
                <input type="password" id="pwd" name="pwd" placeholder="Entrez un mot de passe sécurisé" required>
                <button type="button" class="toggle-password" onclick="togglePasswordVisibility('pwd', this)" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; font-size: 1.2em;">👁️</button>
            </div>
        </div>

        <div class="form-group">
            <label for="confirm_pwd">🔒 Confirmer le mot de passe</label>
            <div style="position: relative;">
                <input type="password" id="confirm_pwd" name="confirm_pwd" placeholder="Confirmez votre mot de passe" required>
                <button type="button" class="toggle-password" onclick="togglePasswordVisibility('confirm_pwd', this)" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; font-size: 1.2em;">👁️</button>
            </div>
        </div>

        <div class="form-group">
            <label for="language">🌐 Langue / Language / اللغة</label>
            <select id="language" name="language" required>
                <option value="fr" <?= (($_SESSION['form_data']['language'] ?? 'fr') === 'fr') ? 'selected' : '' ?>>Français</option>
                <option value="en" <?= (($_SESSION['form_data']['language'] ?? 'fr') === 'en') ? 'selected' : '' ?>>English</option>
                <option value="ar" <?= (($_SESSION['form_data']['language'] ?? 'fr') === 'ar') ? 'selected' : '' ?>>العربية</option>
            </select>
        </div>

        <div class="form-group">
            <label for="country">🌍 Pays / Country / البلد</label>
            <select id="country" name="country" required>
                <?php 
                $countries = getCountriesWithCurrencies();
                $selectedCountry = $_SESSION['form_data']['country'] ?? 'FR';
                foreach ($countries as $code => $data): 
                ?>
                    <option value="<?= $code ?>" <?= ($selectedCountry === $code) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($data['name']) ?> (<?= $data['symbol'] ?> <?= $data['currency'] ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="password-requirements">
            <strong>📋 Conseils pour votre mot de passe:</strong>
            <ul>
                <li>✓ Minimum 6 caractères</li>
                <li>✓ Mélangez majuscules et minuscules</li>
                <li>✓ Ajoutez des chiffres ou symboles</li>
            </ul>
        </div>

        <button type="submit" class="submit-btn">✨ Créer mon compte</button>
    </form>

    <div class="divider">━━━━━━━━━━━━━━━━━━━━━━</div>

    <div class="links">
        <a href="login.php">Déjà inscrit? Se connecter</a>
        <a href="home.html">← Retour accueil</a>
    </div>
</div>

<script src="theme-language.js"></script>
<script>
function togglePasswordVisibility(fieldId, button) {
    const field = document.getElementById(fieldId);
    if (field.type === 'password') {
        field.type = 'text';
        button.textContent = '🙈';
    } else {
        field.type = 'password';
        button.textContent = '👁️';
    }
}
</script>
</body>
</html>
