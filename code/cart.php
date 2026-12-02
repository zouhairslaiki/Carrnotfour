<?php 
include('connect.php');
include('translations.php');
include('countries_currencies.php');

session_start();

$userCurrency = $_SESSION['currency'] ?? 'EUR';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if (isset($_GET['delete_id']) && isset($_GET['produit'])) {
    $delete_id = $_GET['delete_id'];
    $produit_name = $_GET['produit'];
    
    $stmt_delete = $pdo->prepare("DELETE FROM panier WHERE ID = ? AND produit = ? AND paid = FALSE LIMIT 1");
    $stmt_delete->execute([$user_id, $produit_name]);
    header("Location: cart.php");
    exit();
}

$stmt = $pdo->prepare("SELECT produit, prix FROM panier WHERE ID = ? AND paid = FALSE");
$stmt->execute([$user_id]);
$panier = $stmt->fetchAll(PDO::FETCH_ASSOC);

$total = 0;
foreach ($panier as $produit) {
    $total += $produit['prix'];
}
$convertedTotal = convertCurrency($total, 'EUR', $userCurrency);
?>

<!DOCTYPE html>
<html lang="<?= isset($_SESSION['language']) ? $_SESSION['language'] : 'fr' ?>" data-theme="<?= isset($_SESSION['dark_mode']) && $_SESSION['dark_mode'] == 1 ? 'dark' : 'light' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panier - CarrNotFour</title>
    <link rel="stylesheet" href="dark-mode.css">
    <link rel="stylesheet" href="responsive.css">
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

        .nav-links a {
            width: 100%;
            text-align: left;
            margin: 3px 0;
            padding: 10px 15px;
            border-radius: 5px;
            transition: background 0.2s;
        }

        .nav-links a:hover {
            background: rgba(255, 255, 255, 0.1);
        }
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

        .back-btn {
            background: rgba(255, 255, 255, 0.2);
        }

        .container {
            max-width: 900px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .page-title {
            color: white;
            margin-bottom: 40px;
            font-size: 2.5rem;
            text-align: center;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }

        .cart-items {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 25px;
        }

        .cart-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            font-weight: 600;
            display: grid;
            grid-template-columns: 1fr 150px 80px;
            gap: 20px;
        }

        .product-item {
            padding: 20px;
            border-bottom: 1px solid #eee;
            display: grid;
            grid-template-columns: 1fr 150px 80px;
            gap: 20px;
            align-items: center;
        }

        .product-item:last-child {
            border-bottom: none;
        }

        .product-name {
            font-weight: 600;
            color: #333;
            font-size: 1.05rem;
        }

        .price {
            font-weight: bold;
            color: #764ba2;
            font-size: 1.2rem;
            text-align: right;
        }

        .delete-btn {
            background: #ef4444;
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            font-size: 0.85rem;
            transition: all 0.3s;
            text-decoration: none;
        }

        .delete-btn:hover {
            background: #dc2626;
            transform: scale(1.05);
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .empty-icon {
            font-size: 4rem;
            margin-bottom: 15px;
        }

        .summary {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 25px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
            border-bottom: 1px solid #eee;
        }

        .summary-row:last-child {
            border-bottom: none;
        }

        .summary-label {
            font-size: 1rem;
            color: #666;
        }

        .summary-total {
            font-size: 1.8rem;
            font-weight: bold;
            color: #764ba2;
        }

        .button-group {
            display: flex;
            gap: 15px;
            margin-top: 25px;
            flex-wrap: wrap;
        }

        .btn {
            flex: 1;
            min-width: 150px;
            padding: 15px 30px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.3s;
            text-decoration: none;
            text-align: center;
            display: inline-block;
        }

        .btn-pay {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .btn-pay:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        }

        .btn-return {
            background: #6b7280;
            color: white;
        }

        .btn-return:hover {
            background: #5a6370;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>

<div class="navbar">
    <h1>&#128722; CarrNotFour</h1>
    <button class="hamburger" onclick="toggleMenu()">☰</button>
    <div class="nav-links" id="navMenu">
        <a href="clientcat.php">🏠 <?= t('home') ?></a>
        <a href="cart.php" class="active">🛒 <?= t('cart') ?></a>
        <a href="profil.php">👤 <?= t('my_account') ?></a>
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

<div class="container">
    <h2 class="page-title">🛒 <?= t('my_cart') ?></h2>

    <?php if (count($panier) > 0): ?>
        <div class="cart-items">
            <div class="cart-header">
                <span><?= t('product') ?></span>
                <span><?= t('price') ?></span>
                <span>Action</span>
            </div>
            <?php foreach ($panier as $produit): 
                $convertedPrice = convertCurrency($produit['prix'], 'EUR', $userCurrency);
            ?>
                <div class="product-item">
                    <span class="product-name"><?= htmlspecialchars($produit['produit']); ?></span>
                    <span class="price"><?= formatPrice($convertedPrice, $userCurrency); ?></span>
                    <a href="cart.php?delete_id=1&produit=<?= urlencode($produit['produit']); ?>" class="delete-btn">🗑️ <?= t('delete') ?></a>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="summary">
            <div class="summary-row">
                <span class="summary-label">Sous-total</span>
                <span class="price"><?= formatPrice($convertedTotal, $userCurrency); ?></span>
            </div>
            <div class="summary-row">
                <span class="summary-label">Frais de port</span>
                <span class="price"><?= formatPrice(0, $userCurrency); ?></span>
            </div>
            <div class="summary-row" style="border-bottom: 2px solid #eee; padding-top: 20px;">
                <span class="summary-label" style="font-size: 1.2rem; font-weight: 600;"><?= t('total') ?></span>
                <span class="summary-total"><?= formatPrice($convertedTotal, $userCurrency); ?></span>
            </div>
        </div>

        <div class="button-group">
            <form action="payer.php" method="get" style="flex: 1; min-width: 150px;">
                <button type="submit" class="btn btn-pay" style="width: 100%;">💳 <?= t('pay_now') ?></button>
            </form>
            <a href="clientcat.php" class="btn btn-return">← <?= t('back_to_categories') ?></a>
        </div>

    <?php else: ?>
        <div class="empty-state">
            <div class="empty-icon">🛒</div>
            <h2><?= t('empty_cart') ?></h2>
            <p><?= t('start_shopping') ?></p>
            <a href="clientcat.php" class="btn btn-return" style="display: inline-block; margin-top: 20px;">← <?= t('back_to_categories') ?></a>
        </div>
    <?php endif; ?>
</div>

<script src="theme-language.js"></script>
<script>
    <?php if (isset($_SESSION['dark_mode']) && $_SESSION['dark_mode'] == 1): ?>
        localStorage.setItem('theme', 'dark');
    <?php endif; ?>
    
    <?php if (isset($_SESSION['language'])): ?>
        localStorage.setItem('language', '<?= $_SESSION['language'] ?>');
    <?php endif; ?>
</script>

<script>
function toggleMenu() {
    const navMenu = document.getElementById('navMenu');
    navMenu.classList.toggle('active');
}
</script>
</body>
</html>
