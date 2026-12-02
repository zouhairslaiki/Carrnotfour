<?php
include('connect.php');

$categories = $pdo->query('SELECT * FROM categorie')->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Catégories</title>
    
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

        .categories-container {
            margin-top: 30px;
        }

        .category-item {
            background: #fff;
            padding: 20px;
            margin: 10px 0;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .category-item h3 {
            color: #333;
            font-size: 1.5em;
        }

        .category-item p {
            color: #666;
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
    <h2>Liste des Catégories</h2>

    <div class="categories-container">
        <?php foreach ($categories as $categorie): ?>
            <div class="category-item">
                <div>
                    <h3><?= htmlspecialchars($categorie['Libelle']); ?></h3>
                    <p><?= htmlspecialchars($categorie['Description']); ?></p>
                </div>
                <div>
                    <a href="modifier_C.php?id=<?= $categorie['ID']; ?>" class="btn-modifier">Modifier</a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

</body>
</html>
