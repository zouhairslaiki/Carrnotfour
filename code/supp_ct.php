<?php
include('connect.php');

if (isset($_GET['delete_id'])) {
    $delete_id = (int) $_GET['delete_id'];

    $stmt = $pdo->prepare("DELETE FROM categorie WHERE ID = ?");
    $stmt->execute([$delete_id]);

    header('Location: supp_ct.php');
    exit(); 
}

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

        .delete-btn {
            background-color: red;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .delete-btn:hover {
            background-color: darkred;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="categories-container">
        <h2>Catégories</h2>
        <?php foreach ($categories as $categorie): ?>
            <div class="category-item">
                <div>
                    <h3><?= htmlspecialchars($categorie['Libelle']); ?></h3>
                    <p><?= htmlspecialchars($categorie['Description']); ?></p>
                </div>
                <div>
                    <a href="?delete_id=<?= $categorie['ID']; ?>" class="delete-btn">Supprimer</a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

</body>
</html>
