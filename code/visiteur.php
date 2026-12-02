<?php
include('connect.php');

$categorie = $pdo->query('SELECT * FROM categorie')->fetchAll(PDO::FETCH_ASSOC);
$produit = $pdo->query('SELECT * FROM produit')->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Site d'Achat</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

    <div class="navbar">
        <div class="container">
            <a href="#" class="logo">ShopLogo</a>
            <div class="nav-links">
                <a href="#">Accueil</a>
                <a href="#">Panier</a>
                <a href="#">Contact</a>
                <a href="#">Mon Compte</a>
            </div>
        </div>
    </div>

    <div class="main-container">
        <div class="login-form-container">
            <h2>Se Connecter</h2>
            <form action="login.php" method="POST">
                <div class="input-group">
                    <label for="username">Nom d'utilisateur :</label>
                    <input type="text" id="username" name="username" required>
                </div>
                <div class="input-group">
                    <label for="password">Mot de passe :</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <button type="submit" class="btn">Se Connecter</button>
            </form>
        </div>

        <div class="categorie-container">
            <h2>Catégories</h2>
            <ul class="categorie-list">
                <?php foreach ($categorie as $category): ?>
                    <li><a href="#"><?= htmlspecialchars($category['nom']); ?></a></li>
                <?php endforeach; ?>
            </ul>
        </div>

        <div class="product-container">
            <h2>Produits</h2>
            <div class="product-list">
                <?php foreach ($produit as $product): ?>
                    <div class="product-item">
                        <img src="images/<?= htmlspecialchars($product['image']); ?>" alt="<?= htmlspecialchars($product['libelle']); ?>">
                        <h3><?= htmlspecialchars($product['libelle']); ?></h3>
                        <p><?= htmlspecialchars($product['description']); ?></p>
                        <span class="price">€<?= number_format($product['prix'], 2); ?></span>
                        <button class="btn">Ajouter au panier</button>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

</body>
</html>
