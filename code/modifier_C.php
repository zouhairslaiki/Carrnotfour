<?php
include('connect.php');
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php?type=admin");
    exit();
}

if (isset($_GET['id'])) {
    $categorie_id = (int) $_GET['id'];
    $stmt = $pdo->prepare("SELECT * FROM categorie WHERE ID = ?");
    $stmt->execute([$categorie_id]);
    $categorie = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$categorie) {
        echo "Catégorie non trouvée.";
        exit();
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $libelle = trim($_POST['libelle']);
        $description = trim($_POST['description']);

        $stmt = $pdo->prepare("UPDATE categorie SET Libelle = ?, Description = ? WHERE ID = ?");
        $stmt->execute([$libelle, $description, $categorie_id]);

        header('Location: voir_cat.php');
        exit();
    }
} else {
    echo "Aucune catégorie sélectionnée.";
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Modifier Catégorie</title>
    <link rel="stylesheet" href="admin-styles.css">
    <style>
        .form-container {
            background: white;
            padding: 30px;
            border-radius: 12px;
            border-left: 5px solid #f59e0b;
            box-shadow: 0 4px 15px rgba(245, 158, 11, 0.1);
            max-width: 500px;
            margin: 20px auto;
        }

        .form-container h2 {
            color: #333;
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
            color: #333;
            margin-bottom: 8px;
            font-size: 0.95em;
        }

        input[type="text"], 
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
        textarea:focus {
            border-color: #f59e0b;
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.1);
            outline: none;
        }

        textarea {
            resize: vertical;
            height: 120px;
            min-height: 120px;
        }

        .submit-btn {
            background: linear-gradient(135deg, #f59e0b 0%, #f97316 100%);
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
            box-shadow: 0 6px 20px rgba(245, 158, 11, 0.4);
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
    </style>
</head>
<body>

    <nav class="navbar">
        <h1>🛍️ CarrNotFour Admin</h1>
        <div class="nav-links">
            <a href="voir_user.php">👥 Utilisateurs</a>
            <a href="voir_cat.php" class="active">📂 Catégories</a>
            <a href="voir_pr.php">📦 Produits</a>
            <a href="insert_produit.php">➕ Ajouter Produit</a>
            <a href="../deconnexion.php" class="logout-btn">🚪 Logout</a>
        </div>
    </nav>

    <div class="container">
        <a href="voir_cat.php" class="back-btn">← Retour aux Catégories</a>

        <div class="form-container">
            <h2>✏️ Modifier la Catégorie</h2>

            <form action="modifier_C.php?id=<?= $categorie['ID']; ?>" method="POST">
                <div class="form-group">
                    <label for="libelle">📝 Libellé :</label>
                    <input type="text" name="libelle" id="libelle" value="<?= htmlspecialchars($categorie['Libelle']); ?>" placeholder="Ex: Électronique" required>
                </div>

                <div class="form-group">
                    <label for="description">📄 Description :</label>
                    <textarea name="description" id="description" placeholder="Décrivez la catégorie..." required><?= htmlspecialchars($categorie['Description']); ?></textarea>
                </div>

                <button type="submit" class="submit-btn">✅ Mettre à Jour</button>
            </form>
        </div>
    </div>

</body>
</html>
    </form>
</div>

</body>
</html>
