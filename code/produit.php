<?php
include('connect.php');
include('translations.php');
include('countries_currencies.php');

session_start();

$userCurrency = $_SESSION['currency'] ?? 'EUR';

$idc = isset($_GET['idc']) ? $_GET['idc'] : 0;

$produits = $pdo->prepare('SELECT * FROM produit WHERE idc = :idc');
$produits->execute(['idc' => $idc]);
$produits = $produits->fetchAll(PDO::FETCH_ASSOC);

$categorie_stmt = $pdo->prepare('SELECT Libelle FROM categorie WHERE ID = :id');
$categorie_stmt->execute(['id' => $idc]);
$categorie = $categorie_stmt->fetch(PDO::FETCH_ASSOC);
$categorie_name = $categorie ? $categorie['Libelle'] : 'Produits';
?>

<!DOCTYPE html>
<html lang="<?= isset($_SESSION['language']) ? $_SESSION['language'] : 'fr' ?>" data-theme="<?= isset($_SESSION['dark_mode']) && $_SESSION['dark_mode'] == 1 ? 'dark' : 'light' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produits - CarrNotFour</title>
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

        .cart-btn:hover {
            background: #5568d3 !important;
        }

        .container {
            max-width: 1200px;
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

        .success-message {
            background: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 25px;
            font-weight: 500;
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .product-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s;
            border-left: 5px solid #667eea;
            overflow: hidden;
        }

        .product-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.2);
        }

        .product-card h3 {
            color: #667eea;
            font-size: 1.4rem;
            margin-bottom: 12px;
            margin-top: 0;
        }

        .product-card p {
            color: #666;
            line-height: 1.6;
            margin-bottom: 12px;
            font-size: 0.95rem;
        }

        .price {
            font-weight: bold;
            color: #764ba2;
            font-size: 1.3rem;
            margin-bottom: 8px;
        }

        .reduction {
            background: #fff3cd;
            color: #856404;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 0.85rem;
            display: inline-block;
            margin-bottom: 15px;
        }

        .btn {
            display: block;
            padding: 12px 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s;
            text-decoration: none;
            text-align: center;
            width: 100%;
            font-size: 0.95rem;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        }

        .button-group {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }

        .button-group a {
            flex: 1;
            padding: 12px 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 8px;
            text-decoration: none;
            text-align: center;
            font-weight: 600;
            transition: all 0.3s;
        }

        .button-group a:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        }

        .button-group a.secondary {
            background: #6b7280;
        }

        .button-group a.secondary:hover {
            background: #5a6370;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: white;
        }

        .empty-icon {
            font-size: 4rem;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

<div class="navbar">
    <h1>&#128722; CarrNotFour</h1>
    <button class="hamburger" onclick="toggleMenu()">☰</button>
    <div class="nav-links" id="navMenu">
        <a href="clientcat.php">🏠 <?= t('home') ?></a>
        <a href="cart.php">🛒 <?= t('cart') ?></a>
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
    <h2 class="page-title">📦 <?= htmlspecialchars($categorie_name); ?></h2>

    <?php if (isset($_SESSION['message'])): ?>
        <div class="success-message">
            ✓ <?= $_SESSION['message']; ?>
        </div>
        <?php unset($_SESSION['message']); ?>
    <?php endif; ?>

    <?php if (count($produits) > 0): ?>
        <div class="products-grid">
            <?php foreach ($produits as $produit): 
                $convertedPrice = convertCurrency($produit['PRIX'], 'EUR', $userCurrency);
            ?>
                <div class="product-card">
                    <?php if (!empty($produit['IMAGE'])): ?>
                        <img src="uploads/<?= htmlspecialchars($produit['IMAGE']); ?>" alt="<?= htmlspecialchars($produit['LIBELLE']); ?>" style="width: 100%; height: 200px; object-fit: cover; border-radius: 8px; margin-bottom: 15px;">
                    <?php endif; ?>
                    <h3><?= htmlspecialchars($produit['LIBELLE']); ?></h3>
                    <p><?= htmlspecialchars($produit['DESCRIPTION']); ?></p>
                    <div class="price"><?= formatPrice($convertedPrice, $userCurrency); ?></div>
                    <?php if ($produit['REDUCTION'] > 0): ?>
                        <div class="reduction">💰 -<?= htmlspecialchars($produit['REDUCTION']); ?>%</div>
                    <?php endif; ?>
                    <a href="ajouter_panier.php?idp=<?= $produit['ID']; ?>" class="btn">🛒 <?= t('add_to_cart') ?></a>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <div class="empty-icon">📭</div>
            <h2><?= t('no_products') ?></h2>
            <p><?= t('no_products_category') ?></p>
        </div>
    <?php endif; ?>

    <div class="button-group">
        <a href="clientcat.php">← <?= t('back_to_categories') ?></a>
        <a href="cart.php" class="secondary">🛒 <?= t('cart') ?></a>
    </div>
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
