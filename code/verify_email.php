<?php
include('connect.php');
session_start();

$message = '';
$error = '';

if (isset($_GET['token']) && !empty($_GET['token'])) {
    $token = $_GET['token'];
    
    try {
        $stmt = $pdo->prepare("SELECT IDU, USERNAME, email_verified FROM user WHERE verification_token = ? AND email_verified = 0");
        $stmt->execute([$token]);
        
        if ($stmt->rowCount() > 0) {
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            $update = $pdo->prepare("UPDATE user SET email_verified = 1, verified_at = NOW(), verification_token = NULL WHERE IDU = ?");
            $update->execute([$user['IDU']]);
            
            $message = "success";
            
            $_SESSION['user_id'] = $user['IDU'];
            $_SESSION['username'] = $user['USERNAME'];
            
        } else {
            $error = "invalid";
        }
    } catch(PDOException $e) {
        $error = "database";
    }
} else {
    $error = "missing";
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Verification - CarrNotFour</title>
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
            max-width: 600px;
            width: 100%;
            padding: 40px;
            text-align: center;
        }

        .icon {
            font-size: 5rem;
            margin-bottom: 20px;
        }

        .success-icon {
            color: #10b981;
        }

        .error-icon {
            color: #ef4444;
        }

        h1 {
            color: #333;
            margin-bottom: 20px;
            font-size: 2rem;
        }

        p {
            color: #666;
            line-height: 1.6;
            margin-bottom: 15px;
            font-size: 1.1rem;
        }

        .btn {
            display: inline-block;
            padding: 15px 40px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            margin-top: 20px;
            transition: all 0.3s;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
        }

        .divider {
            margin: 30px 0;
            height: 1px;
            background: #e0e0e0;
        }

        .info-box {
            background: #f0f9ff;
            border-left: 4px solid #0ea5e9;
            padding: 15px;
            border-radius: 8px;
            margin-top: 20px;
            text-align: left;
        }

        .error-box {
            background: #fee2e2;
            border-left: 4px solid #ef4444;
            padding: 15px;
            border-radius: 8px;
            margin-top: 20px;
            text-align: left;
        }
    </style>
</head>
<body>

<div class="container">
    <?php if ($message === 'success'): ?>
        <div class="icon success-icon">✅</div>
        <h1>Email Vérifié avec Succès!</h1>
        <h1>Email Verified Successfully!</h1>
        
        <p><strong>Félicitations!</strong> Votre adresse email a été vérifiée.</p>
        <p><strong>Congratulations!</strong> Your email address has been verified.</p>
        
        <div class="divider"></div>
        
        <p>Vous êtes maintenant connecté et pouvez commencer vos achats!<br>
        You are now logged in and can start shopping!</p>
        
        <a href="clientcat.php" class="btn">🛍️ Commencer vos achats / Start Shopping</a>
        
    <?php else: ?>
        <div class="icon error-icon">❌</div>
        <h1>Erreur de Vérification / Verification Error</h1>
        
        <?php if ($error === 'invalid'): ?>
            <div class="error-box">
                <p><strong>FR:</strong> Le lien de vérification est invalide ou a déjà été utilisé.</p>
                <p><strong>EN:</strong> The verification link is invalid or has already been used.</p>
            </div>
        <?php elseif ($error === 'missing'): ?>
            <div class="error-box">
                <p><strong>FR:</strong> Lien de vérification manquant.</p>
                <p><strong>EN:</strong> Missing verification link.</p>
            </div>
        <?php else: ?>
            <div class="error-box">
                <p><strong>FR:</strong> Une erreur s'est produite. Veuillez réessayer.</p>
                <p><strong>EN:</strong> An error occurred. Please try again.</p>
            </div>
        <?php endif; ?>
        
        <div class="info-box">
            <p><strong>Que faire? / What to do?</strong></p>
            <ul>
                <li>Vérifiez que vous avez cliqué sur le dernier email reçu / Check that you clicked the latest email</li>
                <li>Le lien peut expirer après 24 heures / The link may expire after 24 hours</li>
                <li>Contactez le support si le problème persiste / Contact support if the problem persists</li>
            </ul>
        </div>
        
        <a href="login.php" class="btn">← Retour à la connexion / Back to Login</a>
    <?php endif; ?>
</div>

</body>
</html>
