<?php
include('connect.php');

$produits = $pdo->query('SELECT * FROM produit')->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Produits</title>
    
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }

        .container {
            width: 80%;
            margin: 50px auto;
        }

        .products-container {
            margin-top: 30px;
        }

        .product-item {
            background: #fff;
            padding: 20px;
            margin: 10px 0;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .product-item h3 {
            color: #333;
            font-size: 1.5em;
        }

        .product-item p {
            color: #666;
        }

        .price {
            font-weight: bold;
            color: #2e8b57;
        }

        .btn-modifier {
            background-color: #2e8b57;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
        }

        .btn-modifier:hover {
            background-color: #276e4b;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Liste des Produits</h2>

    <div class="products-container">
        <?php foreach ($produits as $produit): ?>
            <div class="product-item">
                <div>
                    <h3><?= htmlspecialchars($produit['LIBELLE']); ?></h3>
                    <p><?= htmlspecialchars($produit['DESCRIPTION']); ?></p>
                    <p class="price">€<?= number_format($produit['PRIX'], 2); ?></p>
                    <p>Réduction: <?= htmlspecialchars($produit['REDUCTION']); ?>%</p>
                </div>
                <div>
                    <a href="modifier_P.php?id=<?= $produit['ID']; ?>" class="btn-modifier">Modifier</a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

</body>
</html>
