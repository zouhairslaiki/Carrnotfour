<?php
include('connect.php');

$categories = $pdo->query('SELECT * FROM categorie')->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catégories</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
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

        .btn-view {
            padding: 10px 20px;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }

        .btn-view:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Catégories</h2>
    <div class="categories-container">
        <?php foreach ($categories as $categorie): ?>
            <div class="category-item">
                <div>
                    <h3><?= htmlspecialchars($categorie['Libelle']); ?></h3>
                    <p><?= htmlspecialchars($categorie['Description']); ?></p>
                </div>
                <a href="client1.php?idc=<?= $categorie['ID']; ?>" class="btn-view">Voir</a>
            </div>
        <?php endforeach; ?>
    </div>
</div>id

</body>
</html>
