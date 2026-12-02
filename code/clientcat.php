<?php
include('connect.php');
include('translations.php');
include('countries_currencies.php');
session_start();

$userCurrency = $_SESSION['currency'] ?? 'EUR';

$categories = $pdo->query('SELECT * FROM categorie')->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="<?= isset($_SESSION['language']) ? $_SESSION['language'] : 'fr' ?>" data-theme="<?= isset($_SESSION['dark_mode']) && $_SESSION['dark_mode'] == 1 ? 'dark' : 'light' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CarrNotFour - Catégories</title>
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

        .nav-links a, .nav-links button {
            width: 100%;
            text-align: left;
            margin: 3px 0;
            padding: 10px 15px;
            border-radius: 5px;
            transition: background 0.2s;
        }

        .nav-links a:hover, .nav-links button:hover {
            background: rgba(255, 255, 255, 0.1);
        }
            background: rgba(255, 255, 255, 0.2);
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 0.95rem;
            font-weight: 500;
        }

        .nav-links {
            display: flex;
            gap: 15px;
            align-items: center;
            flex-wrap: wrap;
            position: relative;
        }

        .profile-wrapper {
            position: relative;
        }

        .nav-links a, .profile-btn {
            color: white;
            text-decoration: none;
            padding: 8px 16px;
            border-radius: 6px;
            transition: all 0.3s;
            font-weight: 500;
            font-size: 0.95rem;
            border: none;
            cursor: pointer;
            background: none;
        }

        .nav-links a:hover, .profile-btn:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
        }

        .cart-btn {
            background: #667eea;
            padding: 8px 20px !important;
            border-radius: 20px !important;
        }

        .cart-btn:hover {
            background: #5568d3 !important;
        }

        .logout-btn {
            background: #f5576c !important;
        }

        .logout-btn:hover {
            background: #e83e52 !important;
        }

        .profile-dropdown {
            display: none;
            position: absolute;
            top: 100%;
            right: 0;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            width: 200px;
            z-index: 200;
            margin-top: 10px;
        }

        .profile-dropdown.active {
            display: block;
        }

        .profile-dropdown a {
            padding: 12px 20px !important;
            display: block;
            color: #333 !important;
            text-decoration: none;
            font-size: 14px;
            border-radius: 0 !important;
            transition: all 0.2s;
        }

        .profile-dropdown a:first-child {
            border-radius: 8px 8px 0 0;
        }

        .profile-dropdown a:last-child {
            border-radius: 0 0 8px 8px;
        }

        .profile-dropdown a:hover {
            background-color: #f0f0f0;
            transform: translateX(5px);
        }

        .profile-dropdown a.logout-link {
            color: #f5576c !important;
            font-weight: 600;
            border-top: 1px solid #eee;
        }

        .profile-dropdown select {
            color: #334155 !important;
            background: white !important;
            border: 2px solid #e2e8f0 !important;
            padding: 6px 32px 6px 10px !important;
            border-radius: 8px !important;
            font-weight: 600 !important;
            transition: all 0.3s ease !important;
            appearance: none !important;
            cursor: pointer !important;
        }

        .profile-dropdown select:hover {
            border-color: #667eea !important;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1) !important;
            transform: scale(1.02) !important;
        }

        .profile-dropdown select:focus {
            border-color: #667eea !important;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.15) !important;
        }

        [data-theme="dark"] .profile-dropdown {
            background-color: #1e293b;
        }

        [data-theme="dark"] .profile-dropdown a {
            color: #f1f5f9 !important;
        }

        [data-theme="dark"] .profile-dropdown a:hover {
            background-color: #334155;
        }

        [data-theme="dark"] .profile-dropdown select {
            background: #0f172a !important;
            border-color: #334155 !important;
            color: #f1f5f9 !important;
        }

        [data-theme="dark"] .profile-dropdown select:hover {
            border-color: #8b5cf6 !important;
            box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.2) !important;
        }

        [data-theme="dark"] .profile-dropdown select:focus {
            border-color: #8b5cf6 !important;
            box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.25) !important;
        }

        [data-theme="dark"] .profile-dropdown a.logout-link {
            color: #fb7185 !important;
            border-top: 1px solid #334155;
        }

        .profile-dropdown a.logout-link:hover {
            background-color: #ffe0e6;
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

        .categories-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .category-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s;
            border-left: 5px solid #667eea;
            overflow: hidden;
        }

        .category-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.2);
        }

        .category-card h3 {
            color: #667eea;
            font-size: 1.6rem;
            margin-bottom: 12px;
            margin-top: 0;
        }

        .category-card p {
            color: #666;
            line-height: 1.6;
            margin-bottom: 20px;
            font-size: 0.95rem;
        }

        .btn {
            display: inline-block;
            padding: 12px 30px;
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
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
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
    <?php if (isset($_SESSION['username'])): ?>
        <span style="color: white; margin-left: 15px;">👋 <?= htmlspecialchars($_SESSION['username']) ?></span>
    <?php endif; ?>
    <button class="hamburger" onclick="toggleMenu()">☰</button>
    <div class="nav-links" id="navMenu">
        <a href="clientcat.php" class="active">🏠 <?= t('home') ?></a>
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
    <h2 class="page-title">📦 <?= t('categories') ?></h2>

    <?php if (count($categories) > 0): ?>
        <div class="categories-grid">
            <?php foreach ($categories as $categorie): ?>
                <div class="category-card">
                    <h3><?= htmlspecialchars($categorie['Libelle']); ?></h3>
                    <p><?= htmlspecialchars($categorie['Description']); ?></p>
                    <a href="produit.php?idc=<?= $categorie['ID']; ?>" class="btn"><?= t('view_products') ?> →</a>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <div class="empty-icon">📂</div>
            <h2><?= t('no_categories') ?></h2>
            <p><?= t('check_back_later') ?></p>
        </div>
    <?php endif; ?>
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
