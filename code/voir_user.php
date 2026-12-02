<?php
include('connect.php');
include('security.php');
secureSessionStart();
setSecurityHeaders();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php?type=admin");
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

$utilisateurs = $pdo->query('
    SELECT u.IDU, u.LOGIN, u.USERNAME, u.country, u.currency, 
           COUNT(DISTINCT p.id) as total_orders,
           COALESCE(SUM(p.pf), 0) as total_spent
    FROM user u
    LEFT JOIN payer p ON u.IDU = p.id
    GROUP BY u.IDU
    ORDER BY u.IDU DESC
')->fetchAll(PDO::FETCH_ASSOC);

$total_earnings = $pdo->query("SELECT COALESCE(SUM(pf), 0) as total FROM payer")->fetch()['total'];
$total_orders = $pdo->query("SELECT COUNT(*) as total FROM payer")->fetch()['total'];
?>
<!DOCTYPE html>
<html lang="<?= isset($_SESSION['language']) ? $_SESSION['language'] : 'fr' ?>" data-theme="<?= isset($_SESSION['dark_mode']) && $_SESSION['dark_mode'] == 1 ? 'dark' : 'light' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Utilisateurs</title>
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
            background: #f5f5f5;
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

        .nav-links a.active {
            background: rgba(255, 255, 255, 0.3);
            border-bottom: 2px solid white;
        }

        .logout-btn {
            background: #f5576c;
            padding: 8px 20px !important;
            border-radius: 20px !important;
        }

        .logout-btn:hover {
            background: #e83e52 !important;
        }

        .container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .page-title {
            color: #333;
            margin-bottom: 30px;
            font-size: 2.5rem;
            text-align: center;
        }

        .users-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .user-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            transition: all 0.3s;
            border-left: 4px solid #667eea;
        }

        .user-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        .user-id {
            background: var(--bg-secondary, #f0f0f0);
            padding: 8px 12px;
            border-radius: 6px;
            font-size: 0.85rem;
            color: var(--text-secondary, #666);
            margin-bottom: 12px;
            display: inline-block;
        }

        .username {
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--text-primary, #667eea);
            margin-bottom: 12px;
            word-break: break-all;
        }

        .password-field {
            background: var(--bg-secondary, #f9f9f9);
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 12px;
        }

        .password-label {
            font-size: 0.85rem;
            color: var(--text-secondary, #888);
            font-weight: 600;
            margin-bottom: 6px;
            display: block;
        }

        .password-value {
            font-family: 'Courier New', monospace;
            color: var(--text-primary, #333);
            word-break: break-all;
        }

        .user-actions {
            display: flex;
            gap: 10px;
            margin-top: 15px;
        }

        .btn {
            flex: 1;
            padding: 10px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s;
            text-decoration: none;
            text-align: center;
            font-size: 0.9rem;
        }

        .btn-delete {
            background: #ef4444;
            color: white;
        }

        .btn-delete:hover {
            background: #dc2626;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #999;
        }

        .empty-icon {
            font-size: 4rem;
            margin-bottom: 15px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: var(--card-bg, white);
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: #667eea;
            margin-bottom: 10px;
        }

        .stat-label {
            color: var(--text-secondary, #666);
            font-weight: 600;
        }

        .chart-container {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            margin-bottom: 40px;
        }

        .chart-title {
            font-size: 1.5rem;
            color: #333;
            margin-bottom: 20px;
            font-weight: 600;
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.7);
            overflow-y: auto;
        }

        .modal-content {
            background: var(--card-bg, white);
            margin: 50px auto;
            padding: 30px;
            border-radius: 15px;
            max-width: 800px;
            width: 90%;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
            position: relative;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid #e2e8f0;
        }

        .modal-title {
            font-size: 1.8rem;
            color: var(--text-primary, #667eea);
            font-weight: 700;
        }

        .close-modal {
            font-size: 2rem;
            font-weight: bold;
            color: #999;
            cursor: pointer;
            border: none;
            background: none;
            transition: all 0.3s;
        }

        .close-modal:hover {
            color: #333;
            transform: scale(1.2);
        }

        .purchase-item {
            background: var(--bg-secondary, #f8fafc);
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 15px;
            border-left: 4px solid #667eea;
        }

        .purchase-date {
            font-size: 0.85rem;
            color: var(--text-secondary, #64748b);
            margin-bottom: 8px;
        }

        .purchase-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 10px;
            margin-top: 10px;
        }

        .detail-item {
            font-size: 0.9rem;
        }

        .detail-label {
            color: #64748b;
            font-weight: 600;
        }

        .purchase-price {
            font-size: 1.3rem;
            font-weight: 700;
            color: #10b981;
            margin-top: 10px;
        }

        .user-card {
            cursor: pointer;
        }

        .user-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(102, 126, 234, 0.3);
        }

        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                gap: 15px;
                padding: 15px 20px;
            }

            .nav-links {
                flex-wrap: wrap;
                justify-content: center;
            }

            .users-grid {
                grid-template-columns: 1fr;
            }

            .page-title {
                font-size: 1.8rem;
            }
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
            <a href="voir_user.php" class="active">👥 Utilisateurs</a>
            <a href="voir_cat.php">📂 Catégories</a>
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
        <h2 class="page-title">👥 Gestion des Utilisateurs</h2>

        <div class="stats">
            <div class="stat-card">
                <div class="stat-number"><?php echo count($utilisateurs); ?></div>
                <div class="stat-label">Utilisateurs Total</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $total_orders; ?></div>
                <div class="stat-label">Commandes Total</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo formatPrice($total_earnings, $currency); ?></div>
                <div class="stat-label">Revenus Total</div>
            </div>
        </div>

        <?php if (count($utilisateurs) > 0): ?>
            <div class="users-grid">
                <?php foreach ($utilisateurs as $utilisateur): ?>
                    <div class="user-card" onclick="showUserPurchases(<?= $utilisateur['IDU']; ?>)">
                        <div class="user-id">ID: #<?= $utilisateur['IDU']; ?></div>
                        <div class="username">👤 <?= htmlspecialchars($utilisateur['USERNAME'] ?? $utilisateur['LOGIN']); ?></div>
                        <div style="font-size: 0.9rem; color: #666; margin-bottom: 10px;">📧 <?= htmlspecialchars($utilisateur['LOGIN']); ?></div>
                        
                        <div class="password-field">
                            <label class="password-label">📊 Statistiques d'achat:</label>
                            <div style="display: flex; gap: 15px; margin-top: 8px;">
                                <div>
                                    <strong><?= $utilisateur['total_orders']; ?></strong> commande(s)
                                </div>
                                <div>
                                    <strong><?= formatPrice($utilisateur['total_spent'], $currency); ?></strong> dépensé
                                </div>
                            </div>
                            <div style="margin-top: 10px; color: #667eea; font-weight: 600; font-size: 0.9rem;">
                                👆 Cliquez pour voir les détails
                            </div>
                        </div>

                        <div class="user-actions">
                            <a href="supp_user.php?id=<?= $utilisateur['IDU']; ?>" 
                               class="btn btn-delete">
                               🗑️ Supprimer
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <div class="empty-icon">👻</div>
                <p>Aucun utilisateur trouvé</p>
            </div>
        <?php endif; ?>
    </div>

<div id="purchasesModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2 class="modal-title" id="modalUsername">Achats de l'utilisateur</h2>
            <button class="close-modal" onclick="closeModal()">&times;</button>
        </div>
        <div id="purchasesList"></div>
    </div>
</div>

<script>
function showUserPurchases(userId) {
    fetch(`get_user_purchases.php?user_id=${userId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById('modalUsername').textContent = `Achats de ${data.username}`;
                
                let html = '';
                if (data.purchases.length > 0) {
                    data.purchases.forEach(purchase => {
                        html += `
                            <div class="purchase-item">
                                <div class="purchase-date">📅 ${purchase.date}</div>
                                <div class="purchase-details">
                                    <div class="detail-item">
                                        <span class="detail-label">Méthode:</span> ${purchase.method}
                                    </div>
                                    <div class="detail-item">
                                        <span class="detail-label">Ville:</span> ${purchase.city}
                                    </div>
                                </div>
                                <div class="detail-item" style="margin-top: 8px;">
                                    <span class="detail-label">Adresse:</span> ${purchase.address}
                                </div>
                                <div class="purchase-price">💰 ${purchase.amount} ${purchase.currency}</div>
                            </div>
                        `;
                    });
                } else {
                    html = '<div class="empty-state"><div class="empty-icon">🛒</div><p>Aucun achat trouvé</p></div>';
                }
                
                document.getElementById('purchasesList').innerHTML = html;
                document.getElementById('purchasesModal').style.display = 'block';
            }
        })
        .catch(error => console.error('Error:', error));
}

function closeModal() {
    document.getElementById('purchasesModal').style.display = 'none';
}

window.onclick = function(event) {
    const modal = document.getElementById('purchasesModal');
    if (event.target == modal) {
        closeModal();
    }
}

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
    }).then(() => {
        console.log('Theme saved:', newTheme);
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
