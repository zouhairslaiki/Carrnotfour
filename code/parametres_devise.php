<?php
include('connect.php');
include('translations.php');
include('countries_currencies.php');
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
    $new_country = $_POST['country'];
    
    $countries = getCountriesWithCurrencies();
    $new_currency = $countries[$new_country]['currency'];
    
    $update = $pdo->prepare("UPDATE user SET country = ?, currency = ? WHERE IDU = ?");
    $update->execute([$new_country, $new_currency, $user_id]);
    
    $_SESSION['country'] = $new_country;
    $_SESSION['currency'] = $new_currency;
    
    $user['country'] = $new_country;
    $user['currency'] = $new_currency;
    
    $message = "✓ " . t('currency_updated');
}
?>

<!DOCTYPE html>
<html lang="<?= isset($_SESSION['language']) ? $_SESSION['language'] : 'fr' ?>" data-theme="<?= isset($_SESSION['dark_mode']) && $_SESSION['dark_mode'] == 1 ? 'dark' : 'light' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= t('currency_settings') ?> - CarrNotFour</title>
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
        }

        .navbar h1 {
            font-size: 1.8rem;
            margin: 0;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            padding: 8px 16px;
            border-radius: 6px;
            transition: all 0.3s;
        }

        .nav-links a:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        .form-container {
            max-width: 600px;
            margin: 50px auto;
            background: white;
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
        }

        h2 {
            color: #667eea;
            margin-bottom: 30px;
            font-size: 2rem;
            text-align: center;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #334155;
            font-weight: 600;
            font-size: 0.95rem;
        }

        .form-group select {
            width: 100%;
            padding: 12px;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s;
        }

        .form-group select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .current-info {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 30px;
            border-left: 4px solid #667eea;
        }

        .current-info h3 {
            color: #667eea;
            margin-bottom: 10px;
            font-size: 1.1rem;
        }

        .current-info p {
            font-size: 1.5rem;
            font-weight: 700;
            color: #334155;
            margin: 5px 0;
        }

        .message {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
            font-weight: 600;
        }

        .message.success {
            background: #d1fae5;
            color: #065f46;
            border: 2px solid #10b981;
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
            display: inline-block;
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

        .currency-icon {
            font-size: 3rem;
            text-align: center;
            margin-bottom: 20px;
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
        <div class="currency-icon">💱</div>
        <h2><?= t('currency_settings') ?></h2>

        <?php if ($message): ?>
            <div class="message success">
                <?= htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <div class="current-info">
            <h3>💰 <?= t('current_currency') ?></h3>
            <?php 
            $countries = getCountriesWithCurrencies();
            $currentCountry = $countries[$user['country']] ?? $countries['FR'];
            ?>
            <p><?= $currentCountry['symbol'] ?> <?= $currentCountry['currency'] ?></p>
            <small style="color: #64748b;"><?= htmlspecialchars($currentCountry['name']) ?></small>
        </div>

        <form method="POST">
            <div class="form-group">
                <label for="country">🌍 <?= t('select_currency') ?></label>
                <select id="country" name="country" required>
                    <?php foreach ($countries as $code => $data): ?>
                        <option value="<?= $code ?>" <?= ($user['country'] === $code) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($data['name']) ?> - <?= $data['symbol'] ?> <?= $data['currency'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="button-group">
                <button type="submit" class="btn btn-primary">💾 <?= t('save_changes') ?></button>
                <a href="profil.php" class="btn btn-secondary">← <?= t('back') ?></a>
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
