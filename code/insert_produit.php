<?php 
include('connect.php');
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php?type=admin");
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr" data-theme="<?= isset($_SESSION['dark_mode']) && $_SESSION['dark_mode'] == 1 ? 'dark' : 'light' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Ajouter Produit</title>
    <link rel="stylesheet" href="admin-styles.css">
    <link rel="stylesheet" href="dark-mode.css">
    <link rel="stylesheet" href="responsive.css">
    <style>
        .form-container {
            background: var(--card-bg, white);
            padding: 30px;
            border-radius: 12px;
            border-left: 5px solid #667eea;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.1);
            max-width: 600px;
            margin: 20px auto;
        }

        .form-container h2 {
            color: var(--text-primary, #333);
            margin-top: 0;
            margin-bottom: 25px;
            font-size: 1.8em;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-weight: 600;
            color: var(--text-primary, #333);
            margin-bottom: 8px;
            font-size: 0.95em;
        }

        input[type="text"], 
        input[type="number"], 
        input[type="file"],
        select, 
        textarea {
            width: 100%;
            padding: 12px;
            border: 1.5px solid #e0e0e0;
            border-radius: 8px;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
            font-size: 0.95em;
            transition: all 0.3s ease;
        }

        input[type="text"]:focus, 
        input[type="number"]:focus, 
        input[type="file"]:focus,
        select:focus, 
        textarea:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
            outline: none;
        }

        textarea {
            resize: vertical;
            height: 120px;
            min-height: 120px;
        }

        .submit-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            width: 100%;
            font-size: 1em;
            font-weight: 600;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        }

        .back-btn {
            display: inline-block;
            background: #6b7280;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            margin-bottom: 20px;
            transition: all 0.3s ease;
        }

        .back-btn:hover {
            background: #4b5563;
            transform: translateY(-2px);
        }

        .success-message {
            background: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .error-message {
            background: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .message-success {
            color: green;
            font-size: 18px;
            text-align: center;
            margin-top: 20px;
        }

        .message-error {
            color: red;
            font-size: 18px;
            text-align: center;
            margin-top: 20px;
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
            <a href="voir_pr.php">📦 Produits</a>
            <a href="insert_produit.php" class="active">➕ Ajouter Produit</a>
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
        <a href="voir_pr.php" class="back-btn">← Retour aux Produits</a>

        <div class="form-container">
            <h2>➕ Ajouter un Nouveau Produit</h2>
            <form action="insertP.php" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="libelle">📝 Libellé du produit :</label>
                    <input type="text" id="libelle" name="libelle" placeholder="Nom du produit" required>
                </div>

                <div class="form-group">
                    <label for="description">📄 Description :</label>
                    <textarea id="description" name="description" placeholder="Décrivez votre produit..." required></textarea>
                </div>

                <div class="form-group">
                    <label for="prix">💰 Prix (DH) :</label>
                    <input type="number" id="prix" name="prix" step="0.01" placeholder="Ex: 99.99" required>
                </div>

                <div class="form-group">
                    <label for="reduction">🏷️ Réduction (%) :</label>
                    <input type="number" id="reduction" name="reduction" step="0.01" min="0" max="100" placeholder="Ex: 10" required>
                </div>

                <div class="form-group">
                    <label for="image">🖼️ Image du produit :</label>
                    <input type="file" id="image" name="image" accept="image/*" required>
                </div>

                <div class="form-group">
                    <label for="categorie">📂 Catégorie :</label>
                    <select id="categorie" name="categorie" required>
                        <option value="">Sélectionnez une catégorie</option>
                        <?php
                        $categories = $pdo->query('SELECT ID, Libelle FROM categorie')->fetchAll(PDO::FETCH_ASSOC);
                        foreach ($categories as $categorie) {
                            echo "<option value='" . $categorie['ID'] . "'>" . htmlspecialchars($categorie['Libelle']) . "</option>";
                        }
                        ?>
                    </select>
                </div>

                <button type="submit" class="submit-btn">✅ Ajouter le Produit</button>
            </form>
        </div>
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
