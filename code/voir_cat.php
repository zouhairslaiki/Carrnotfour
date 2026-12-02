<?php
include('connect.php');
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php?type=admin");
    exit();
}

if (isset($_GET['delete_id'])) {
    $delete_id = (int) $_GET['delete_id'];
    $stmt = $pdo->prepare("DELETE FROM categorie WHERE ID = ?");
    $stmt->execute([$delete_id]);
    header('Location: voir_cat.php');
    exit();
}

$categories = $pdo->query('SELECT ID, Libelle, Description FROM categorie')->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr" data-theme="<?= isset($_SESSION['dark_mode']) && $_SESSION['dark_mode'] == 1 ? 'dark' : 'light' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Catégories</title>
    <link rel="stylesheet" href="admin-styles.css">
    <link rel="stylesheet" href="dark-mode.css">
    <link rel="stylesheet" href="responsive.css">
    <style>
        .category-card {
            border-left-color: #f59e0b;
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
            <a href="voir_cat.php" class="active">📂 Catégories</a>
            <a href="voir_pr.php">📦 Produits</a>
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
        <h2 class="page-title">📂 Gestion des Catégories</h2>

        <div class="stats">
            <div class="stat-card">
                <div class="stat-number"><?php echo count($categories); ?></div>
                <div class="stat-label">Catégories Total</div>
            </div>
        </div>

        <?php if (count($categories) > 0): ?>
            <div class="categories-grid">
                <?php foreach ($categories as $categorie): ?>
                    <div class="category-card">
                        <div class="item-id">ID: #<?= $categorie['ID']; ?></div>
                        <div class="item-title">📂 <?= htmlspecialchars($categorie['Libelle']); ?></div>
                        
                        <div class="item-field">
                            <label class="item-label">Description:</label>
                            <div class="item-value"><?= htmlspecialchars($categorie['Description']); ?></div>
                        </div>

                        <div class="item-actions">
                            <a href="modifier_C.php?id=<?= $categorie['ID']; ?>" class="btn btn-edit">✏️ Modifier</a>
                            <a href="voir_cat.php?delete_id=<?= $categorie['ID']; ?>" class="btn btn-delete">🗑️ Supprimer</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <div class="empty-icon">📭</div>
                <p>Aucune catégorie trouvée</p>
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
