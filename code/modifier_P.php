<?php
include('connect.php');
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php?type=admin");
    exit();
}

$success_message = '';
$error_message = '';

if (isset($_GET['id'])) {
    $produit_id = (int) $_GET['id'];
    $stmt = $pdo->prepare("SELECT * FROM produit WHERE ID = ?");
    $stmt->execute([$produit_id]);
    $produit = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$produit) {
        echo "Produit non trouvé.";
        exit();
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $libelle = trim($_POST['libelle']);
        $description = trim($_POST['description']);
        $prix = (float) $_POST['prix'];
        $reduction = (int) $_POST['reduction'];
        $image = $produit['IMAGE']; // Keep current image by default

        // Handle image deletion
        if (isset($_POST['delete_image']) && $_POST['delete_image'] == '1') {
            if (!empty($image) && file_exists('uploads/' . $image)) {
                unlink('uploads/' . $image);
            }
            $image = NULL;
        }

        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            if (!empty($produit['IMAGE']) && file_exists('uploads/' . $produit['IMAGE'])) {
                unlink('uploads/' . $produit['IMAGE']);
            }

            $file = $_FILES['image'];
            $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            $filename = $file['name'];
            $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

            if (in_array($ext, $allowed)) {
                $new_filename = 'product_' . $produit_id . '_' . time() . '_' . rand(1000, 9999) . '.' . $ext;
                if (move_uploaded_file($file['tmp_name'], 'uploads/' . $new_filename)) {
                    $image = $new_filename;
                } else {
                    $error_message = "Erreur lors du téléchargement du fichier.";
                }
            } else {
                $error_message = "Format de fichier non autorisé. Acceptés: " . implode(', ', $allowed);
            }
        }

        if (empty($error_message)) {
            $stmt = $pdo->prepare("UPDATE produit SET LIBELLE = ?, DESCRIPTION = ?, PRIX = ?, REDUCTION = ?, IMAGE = ? WHERE ID = ?");
            $stmt->execute([$libelle, $description, $prix, $reduction, $image, $produit_id]);
            $success_message = "Produit mise à jour avec succès!";
            
            // Refresh product data
            $stmt = $pdo->prepare("SELECT * FROM produit WHERE ID = ?");
            $stmt->execute([$produit_id]);
            $produit = $stmt->fetch(PDO::FETCH_ASSOC);
        }
    }
} else {
    echo "Aucun produit sélectionné.";
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Modifier Produit</title>
    <link rel="stylesheet" href="admin-styles.css">
    <style>
        .form-container {
            background: white;
            padding: 30px;
            border-radius: 12px;
            border-left: 5px solid #10b981;
            box-shadow: 0 4px 15px rgba(16, 185, 129, 0.1);
            max-width: 600px;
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
        input[type="number"], 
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
        textarea:focus {
            border-color: #10b981;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
            outline: none;
        }

        textarea {
            resize: vertical;
            height: 120px;
            min-height: 120px;
        }

        .image-section {
            background: #f9fafb;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 2px dashed #e0e0e0;
        }

        .current-image {
            text-align: center;
            margin-bottom: 15px;
        }

        .current-image img {
            max-width: 200px;
            max-height: 200px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .current-image p {
            color: #666;
            font-size: 0.9em;
            margin-top: 10px;
        }

        .image-actions {
            display: flex;
            gap: 10px;
            margin-bottom: 15px;
        }

        .delete-image-btn {
            background: #ef4444;
            color: white;
            padding: 8px 12px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.9em;
            transition: all 0.3s;
        }

        .delete-image-btn:hover {
            background: #dc2626;
        }

        .submit-btn {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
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
            box-shadow: 0 6px 20px rgba(16, 185, 129, 0.4);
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
    </style>
</head>
<body>

    <nav class="navbar">
        <h1>🛍️ CarrNotFour Admin</h1>
        <div class="nav-links">
            <a href="voir_user.php">👥 Utilisateurs</a>
            <a href="voir_cat.php">📂 Catégories</a>
            <a href="voir_pr.php" class="active">📦 Produits</a>
            <a href="insert_produit.php">➕ Ajouter Produit</a>
            <a href="../deconnexion.php" class="logout-btn">🚪 Logout</a>
        </div>
    </nav>

    <div class="container">
        <a href="voir_pr.php" class="back-btn">← Retour aux Produits</a>

        <div class="form-container">
            <h2>✏️ Modifier le Produit</h2>

            <?php if (!empty($success_message)): ?>
                <div class="success-message">✅ <?= $success_message; ?></div>
            <?php endif; ?>
            
            <?php if (!empty($error_message)): ?>
                <div class="error-message">❌ <?= $error_message; ?></div>
            <?php endif; ?>

            <form action="modifier_P.php?id=<?= $produit['ID']; ?>" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="libelle">📝 Libellé :</label>
                    <input type="text" name="libelle" id="libelle" value="<?= htmlspecialchars($produit['LIBELLE']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="description">📄 Description :</label>
                    <textarea name="description" id="description" required><?= htmlspecialchars($produit['DESCRIPTION']); ?></textarea>
                </div>

                <div class="form-group">
                    <label for="prix">💰 Prix (DH) :</label>
                    <input type="number" name="prix" id="prix" value="<?= $produit['PRIX']; ?>" step="0.01" required>
                </div>

                <div class="form-group">
                    <label for="reduction">🏷️ Réduction (%) :</label>
                    <input type="number" name="reduction" id="reduction" value="<?= $produit['REDUCTION']; ?>" min="0" max="100" required>
                </div>

                <div class="image-section">
                    <h3 style="margin-top: 0; color: #333; font-size: 1.1em;">🖼️ Gestion de l'Image</h3>
                    
                    <?php if (!empty($produit['IMAGE']) && file_exists('uploads/' . $produit['IMAGE'])): ?>
                        <div class="current-image">
                            <img src="uploads/<?= $produit['IMAGE']; ?>" alt="<?= htmlspecialchars($produit['LIBELLE']); ?>">
                            <p>Image actuelle</p>
                            <div class="image-actions">
                                <button type="button" class="delete-image-btn" onclick="document.getElementById('delete_image').value = '1'; this.style.opacity = '0.5'; this.textContent = '✓ À supprimer'; this.disabled = true;">🗑️ Supprimer cette image</button>
                            </div>
                            <input type="hidden" id="delete_image" name="delete_image" value="0">
                        </div>
                    <?php else: ?>
                        <div class="current-image">
                            <p style="color: #999; font-style: italic;">Aucune image associée</p>
                        </div>
                    <?php endif; ?>

                    <label for="image" style="margin-bottom: 10px;">📤 Charger une nouvelle image :</label>
                    <input type="file" id="image" name="image" accept="image/*" style="padding: 8px; border: 1px solid #e0e0e0;">
                    <p style="font-size: 0.85em; color: #666; margin-top: 8px;">Formats acceptés: JPG, PNG, GIF, WebP. Max 5MB. La nouvelle image remplacera l'ancienne.</p>
                </div>

                <button type="submit" class="submit-btn">✅ Mettre à Jour</button>
            </form>
        </div>
    </div>

</body>
</html>
