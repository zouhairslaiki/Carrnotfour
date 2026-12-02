<?php
include('connect.php');
include('email_functions.php');
include('translations.php');
session_start();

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
    $new_username = trim($_POST['username']);

    if ($new_username === $user['USERNAME']) {
        $message = t('no_changes');
    } else {
        if (empty($new_username)) {
            $message = t('username_empty');
        } else {
            $check = $pdo->prepare("SELECT * FROM user WHERE USERNAME = ? AND IDU != ?");
            $check->execute([$new_username, $user_id]);

            if ($check->rowCount() > 0) {
                $message = t('username_exists');
            } else {
                $update = $pdo->prepare("UPDATE user SET USERNAME = ? WHERE IDU = ?");
                $update->execute([$new_username, $user_id]);
                $user['USERNAME'] = $new_username;
                $_SESSION['username'] = $new_username;
                $message = "✓ " . t('username_updated');
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="<?= isset($_SESSION['language']) ? $_SESSION['language'] : 'fr' ?>" data-theme="<?= isset($_SESSION['dark_mode']) && $_SESSION['dark_mode'] == 1 ? 'dark' : 'light' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier Nom d'Utilisateur - CarrNotFour</title>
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
            max-width: 500px;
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

        .form-group {
            margin-bottom: 20px;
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
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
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

        .button-group {
            display: flex;
            gap: 10px;
            justify-content: center;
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
            background: #e2e8f0;
            color: #333;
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
        <h2>✏️ <?= t('change_username') ?></h2>

        <?php if ($message): ?>
            <div class="message <?php echo strpos($message, '✓') !== false ? 'success' : 'error'; ?>">
                <?= htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label for="username">👤 <?= t('username') ?></label>
                <input type="text" id="username" name="username" value="<?= htmlspecialchars($user['USERNAME']); ?>" required>
            </div>

            <div class="button-group">
                <button type="submit" class="btn btn-primary"><?= t('save_changes') ?></button>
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
