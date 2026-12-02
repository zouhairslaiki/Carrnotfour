<?php
include('connect.php');
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php?type=admin");
    exit();
}

if (isset($_GET['delete_id'])) {
    $delete_id = (int) $_GET['delete_id'];
    $stmt = $pdo->prepare("DELETE FROM produit WHERE ID = ?");
    $stmt->execute([$delete_id]);
    header('Location: voir_pr.php');
    exit();
}

function formatPrice($price, $currency = 'MAD') {
    $rates = [
        'MAD' => 1,
        'EUR' => 0.092,
        'USD' => 0.10,
        'GBP' => 0.078
    ];
    
    $symbols = [
        'MAD' => 'DH',
        'EUR' => '€',
        'USD' => '$',
        'GBP' => '£'
    ];
    
    $convertedPrice = $price * $rates[$currency];
    return number_format($convertedPrice, 2) . ' ' . $symbols[$currency];
}

$currency = $_SESSION['currency'] ?? 'MAD';

$produits = $pdo->query('SELECT ID, LIBELLE, DESCRIPTION, PRIX, REDUCTION, IMAGE, idc FROM produit')->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr" data-theme="<?= isset($_SESSION['dark_mode']) && $_SESSION['dark_mode'] == 1 ? 'dark' : 'light' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Produits</title>
    <link rel="stylesheet" href="admin-styles.css">
    <link rel="stylesheet" href="dark-mode.css">
    <link rel="stylesheet" href="responsive.css">
    <style>
        .product-card {
            border-left-color: #10b981;
        }

        .product-image {
            width: 100%;
            height: 200px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 8px;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 14px;
            text-align: center;
            padding: 10px;
            box-sizing: border-box;
            overflow: hidden;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .product-price {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 10px 0;
            font-weight: bold;
        }

        .product-price .price {
            color: #10b981;
            font-size: 1.2em;
        }

        .product-price .reduction {
            background: #ef4444;
            color: white;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.9em;
        }

        .category-badge {
            display: inline-block;
            background: #667eea;
            color: white;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.85em;
            margin-bottom: 10px;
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

        .navbar {
            position: relative;
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <h1>&#128722; CarrNotFour Admin</h1>
        <button class="hamburger" onclick="toggleMenu()">☰</button>
        <div class="nav-links" id="navMenu">
            <a href="voir_user.php">👥 Utilisateurs</a>
            <a href="voir_cat.php">📂 Catégories</a>
            <a href="voir_pr.php" class="active">📦 Produits</a>
            <a href="insert_produit.php">➕ Ajouter Produit</a>
            <a href="admin.html">⬅️ Menu Admin</a>
            <button onclick="toggleTheme()" style="background: rgba(255,255,255,0.2); border: none; padding: 8px 16px; border-radius: 6px; color: white; cursor: pointer; font-weight: 500; font-size: 0.95rem;">
                🌓 Theme
            </button>
            <div style="padding: 8px 16px;">
                <label style="color: white; font-size: 0.9rem; display: block; margin-bottom: 5px;">💱 Devise</label>
                <select id="currencySelector" onchange="changeCurrency()" style="background: rgba(255,255,255,0.2); border: 1px solid rgba(255,255,255,0.3); padding: 6px 12px; border-radius: 6px; color: white; cursor: pointer; font-weight: 500; width: 100%;">
                    <option value="MAD">MAD (DH)</option>
                    <option value="EUR">€ EUR</option>
                    <option value="USD">$ USD</option>
                    <option value="GBP">£ GBP</option>
                </select>
            </div>
            <div style="padding: 8px 16px;">
                <label style="color: white; font-size: 0.9rem; display: block; margin-bottom: 5px;">🌐 Language</label>
                <select id="languageSelector" onchange="changeLanguage(this.value)" style="background: rgba(255,255,255,0.2); border: 1px solid rgba(255,255,255,0.3); padding: 6px 12px; border-radius: 6px; color: white; cursor: pointer; font-weight: 500; width: 100%;">
                    <option value="fr">🇫🇷 Français</option>
                    <option value="en">🇬🇧 English</option>
                    <option value="ar">🇸🇦 العربية</option>
                </select>
            </div>
            <a href="deconnexion.php" class="logout-btn">🚪 Logout</a>
        </div>
    </nav>

    <div class="container">
        <h2 class="page-title">📦 Gestion des Produits</h2>

        <div class="stats">
            <div class="stat-card">
                <div class="stat-number"><?php echo count($produits); ?></div>
                <div class="stat-label">Produits Total</div>
            </div>
        </div>

        <?php if (count($produits) > 0): ?>
            <div class="products-grid">
                <?php foreach ($produits as $produit): ?>
                    <div class="product-card">
                        <div class="product-image">
                            <?php if (!empty($produit['IMAGE']) && file_exists('uploads/' . $produit['IMAGE'])): ?>
                                <img src="uploads/<?= $produit['IMAGE']; ?>" alt="<?= htmlspecialchars($produit['LIBELLE']); ?>">
                            <?php else: ?>
                                <span>📸 Pas d'image</span>
                            <?php endif; ?>
                        </div>

                        <div class="item-id">ID: #<?= $produit['ID']; ?></div>
                        <span class="category-badge">Catégorie ID: <?= $produit['idc']; ?></span>
                        
                        <div class="item-title"><?= htmlspecialchars($produit['LIBELLE']); ?></div>

                        <div class="item-field">
                            <label class="item-label">Description:</label>
                            <div class="item-value"><?= htmlspecialchars(substr($produit['DESCRIPTION'], 0, 80)); ?>...</div>
                        </div>

                        <div class="product-price">
                            <span class="price"><?= formatPrice($produit['PRIX'], $currency); ?></span>
                            <?php if ($produit['REDUCTION'] > 0): ?>
                                <span class="reduction">-<?= $produit['REDUCTION']; ?>%</span>
                            <?php endif; ?>
                        </div>

                        <div class="item-actions">
                            <a href="modifier_P.php?id=<?= $produit['ID']; ?>" class="btn btn-edit">✏️ Modifier</a>
                            <a href="voir_pr.php?delete_id=<?= $produit['ID']; ?>" class="btn btn-delete">🗑️ Supprimer</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <div class="empty-icon">📦</div>
                <p>Aucun produit trouvé</p>
            </div>
        <?php endif; ?>
    </div>

<script>
function toggleTheme() {
    const html = document.documentElement;
    const currentTheme = html.getAttribute('data-theme');
    const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
    
    html.setAttribute('data-theme', newTheme);
    localStorage.setItem('admin_theme', newTheme);
    
    fetch('update_preferences.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({
            key: 'dark_mode',
            value: newTheme === 'dark' ? '1' : '0'
        })
    });
}

function toggleMenu() {
    const navMenu = document.getElementById('navMenu');
    navMenu.classList.toggle('active');
}

function changeCurrency() {
    const currency = document.getElementById('currencySelector').value;
    localStorage.setItem('admin_currency', currency);
    
    fetch('update_preferences.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({
            key: 'currency',
            value: currency
        })
    }).then(() => {
        console.log('Currency saved:', currency);
        location.reload();
    });
}

function changeLanguage(lang) {
    fetch('update_preferences.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({key: 'language', value: lang})
    }).then(() => location.reload());
}

document.addEventListener('DOMContentLoaded', function() {
    const serverTheme = '<?= isset($_SESSION['dark_mode']) && $_SESSION['dark_mode'] == 1 ? 'dark' : 'light' ?>';
    const localTheme = localStorage.getItem('admin_theme');
    const theme = localTheme || serverTheme;
    
    document.documentElement.setAttribute('data-theme', theme);
    localStorage.setItem('admin_theme', theme);
    
    const savedCurrency = localStorage.getItem('admin_currency') || 'MAD';
    const currencySelector = document.getElementById('currencySelector');
    if (currencySelector) {
        currencySelector.value = savedCurrency;
    }
});
</script>

</body>
</html>