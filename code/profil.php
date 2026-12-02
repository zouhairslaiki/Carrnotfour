<?php
include('connect.php');
include('translations.php');
include('countries_currencies.php');
session_start();

$userCurrency = $_SESSION['currency'] ?? 'EUR';

if (!isset($_SESSION['user_id'])) {
    header("Location: Carrnotfour/code/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT * FROM user WHERE IDU = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (isset($user['currency'])) {
    $_SESSION['currency'] = $user['currency'];
    $_SESSION['country'] = $user['country'];
    $userCurrency = $user['currency'];
}

$orders = $pdo->prepare("SELECT * FROM payer WHERE id = ? ORDER BY date_paiement DESC");
$orders->execute([$user_id]);
$userOrders = $orders->fetchAll(PDO::FETCH_ASSOC);

$cart = $pdo->prepare("SELECT * FROM panier WHERE ID = ? LIMIT 5");
$cart->execute([$user_id]);
$cartItems = $cart->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<!DOCTYPE html>
<html lang="<?= isset($_SESSION['language']) ? $_SESSION['language'] : 'fr' ?>" data-theme="<?= isset($_SESSION['dark_mode']) && $_SESSION['dark_mode'] == 1 ? 'dark' : 'light' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Profil - CarrNotFour</title>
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

        .hamburger {
            display: block;
            background: none;
            border: none;
            color: white;
            font-size: 1.8rem;
            cursor: pointer;
            padding: 5px;
            margin-left: auto;
            position: relative;
        }

        .nav-links {
            display: none;
            position: absolute;
            top: 50px;
            right: 10px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            flex-direction: column;
            padding: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
            z-index: 1000;
            border-radius: 8px;
            min-width: 200px;
        }

        .nav-links.active {
            display: flex;
        }

        .nav-links a,
        .nav-links button {
            width: 100%;
            text-align: left;
            margin: 3px 0;
            padding: 10px 15px;
            border-radius: 5px;
            transition: background 0.2s;
        }

        .nav-links a:hover,
        .nav-links button:hover {
            background: rgba(255, 255, 255, 0.1);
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

        .profile-container {
            max-width: 900px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .profile-header {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
            border-left: 5px solid #667eea;
        }

        .profile-header h2 {
            color: #667eea;
            margin-bottom: 20px;
            font-size: 28px;
        }

        .profile-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 25px;
        }

        .info-item {
            background: #f8fafc;
            padding: 15px;
            border-radius: 8px;
            border-left: 4px solid #667eea;
        }

        .info-label {
            font-weight: 600;
            color: #64748b;
            font-size: 14px;
            margin-bottom: 5px;
        }

        .info-value {
            font-size: 18px;
            color: #1e293b;
            font-weight: 500;
        }

        .action-buttons {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
            font-size: 0.95rem;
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
            transform: translateY(-2px);
        }

        .section {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }

        .section h3 {
            color: #667eea;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e2e8f0;
            font-size: 1.3rem;
        }

        .order-item,
        .cart-item {
            background: #f8fafc;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-left: 4px solid #667eea;
        }

        .order-details {
            flex: 1;
        }

        .order-date {
            font-size: 12px;
            color: #64748b;
            margin-top: 5px;
        }

        .order-price {
            font-weight: 700;
            color: #10b981;
            font-size: 18px;
        }

        .empty-state {
            text-align: center;
            padding: 40px;
            color: #64748b;
        }

        .empty-state-icon {
            font-size: 48px;
            margin-bottom: 15px;
        }

        @media (max-width: 768px) {
            .profile-info {
                grid-template-columns: 1fr;
            }

            .action-buttons {
                flex-direction: column;
            }

            .btn {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h1>&#128722; CarrNotFour</h1>
        <button class="hamburger" onclick="toggleMenu()">☰</button>
        <div class="nav-links" id="navMenu">
            <a href="cart.php">🛒 <?= t('cart') ?></a>
            <a href="clientcat.php">← <?= t('back') ?></a>
            <a href="profil.php" class="active">👤 <?= t('my_account') ?></a>
            <button onclick="toggleTheme()" style="background: rgba(255,255,255,0.2); border: none; padding: 10px 15px; border-radius: 6px; color: white; cursor: pointer; font-weight: 500; font-size: 0.95rem; width: 100%; text-align: left; margin: 3px 0;">
                🌓 Theme
            </button>
            <div style="padding: 8px 16px;">
                <label style="color: white; font-size: 0.9rem; display: block; margin-bottom: 5px;">🌐 Language</label>
                <select id="languageSelector" onchange="changeLanguage(this.value)" style="background: rgba(255,255,255,0.2); border: 1px solid rgba(255,255,255,0.3); padding: 6px 12px; border-radius: 6px; color: white; cursor: pointer; font-weight: 500; width: 100%;">
                    <option value="fr" <?= (isset($_SESSION['language']) && $_SESSION['language'] == 'fr') ? 'selected' : '' ?>>🇫🇷 Français</option>
                    <option value="en" <?= (isset($_SESSION['language']) && $_SESSION['language'] == 'en') ? 'selected' : '' ?>>🇬🇧 English</option>
                    <option value="ar" <?= (isset($_SESSION['language']) && $_SESSION['language'] == 'ar') ? 'selected' : '' ?>>🇸🇦 العربية</option>
                </select>
            </div>
            <a href="deconnexion.php">🚪 <?= t('logout') ?></a>
        </div>
    </div>

    <div class="profile-container">
        <div class="profile-header">
            <h2>👤 <?= t('my_profile') ?></h2>

            <div class="profile-info">
                <div class="info-item">
                    <div class="info-label"><?= t('username') ?></div>
                    <div class="info-value"><?= htmlspecialchars($user['LOGIN']); ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label"><?= t('user_id') ?></div>
                    <div class="info-value">#<?= $user['IDU']; ?></div>
                </div>
            </div>

            <div class="action-buttons">
                <a href="modifier_nom.php" class="btn btn-primary">✏️ <?= t('edit_name') ?></a>
                <a href="parametres_securite.php" class="btn btn-primary">🔒 <?= t('security') ?></a>
                <a href="parametres_devise.php" class="btn btn-primary">💱 <?= t('currency') ?></a>
            </div>
        </div>

        <div class="section">
            <h3>📦 <?= t('recent_orders') ?></h3>
            <?php if (count($userOrders) > 0): ?>
                <?php foreach ($userOrders as $order): 
                    $convertedOrderPrice = convertCurrency($order['pf'], 'EUR', $userCurrency);
                ?>
                    <div class="order-item">
                        <div class="order-details">
                            <strong><?= htmlspecialchars($order['methode']); ?></strong>
                            <div class="order-date"><?= htmlspecialchars($order['adresse']); ?>, <?= htmlspecialchars($order['ville']); ?></div>
                        </div>
                        <div class="order-price"><?= formatPrice($convertedOrderPrice, $userCurrency); ?></div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="empty-state">
                    <div class="empty-state-icon">📦</div>
                    <p><?= t('no_orders') ?></p>
                </div>
            <?php endif; ?>
        </div>

        <div class="section">
            <h3>🛒 <?= t('cart_items') ?></h3>
            <?php if (count($cartItems) > 0): ?>
                <?php foreach ($cartItems as $item): 
                    $convertedItemPrice = convertCurrency($item['prix'], 'EUR', $userCurrency);
                ?>
                    <div class="cart-item">
                        <div class="order-details">
                            <strong><?= htmlspecialchars($item['produit']); ?></strong>
                            <div class="order-date"><?= t('status') ?>: <?= $item['paid'] ? '✅ ' . t('paid') : '⏳ ' . t('pending'); ?></div>
                        </div>
                        <div style="display: flex; align-items: center; gap: 15px;">
                            <div class="order-price"><?= formatPrice($convertedItemPrice, $userCurrency); ?></div>
                            <a href="ajouter_panier.php?idp=<?= $item['idp']; ?>" class="btn btn-secondary" style="padding: 8px 16px; font-size: 0.85rem;">🗑️ <?= t('remove') ?></a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="empty-state">
                    <div class="empty-state-icon">🛒</div>
                    <p><?= t('empty_cart') ?></p>
                </div>
            <?php endif; ?>
        </div>
    </div>
<script src="theme-language.js"></script>
<script>
    function toggleMenu() {
        const navMenu = document.getElementById('navMenu');
        navMenu.classList.toggle('active');
    }

    <?php if (isset($_SESSION['dark_mode']) && $_SESSION['dark_mode'] == 1): ?>
        localStorage.setItem('theme', 'dark');
    <?php endif; ?>
    
    <?php if (isset($_SESSION['language'])): ?>
        localStorage.setItem('language', '<?= $_SESSION['language'] ?>');
    <?php endif; ?>
</script>
</body>
</html>
