<?php
require_once('connect.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $libelle = $_POST['libelle'];
    $description = $_POST['description'];
    $prix = $_POST['prix'];
    $reduction = $_POST['reduction'];
    $categorie = $_POST['categorie']; 
    
    $image_name = '';
    $error_message = '';
    
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['image'];
        
        $allowed_ext = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $allowed_mime = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        
        $filename = basename($file['name']);
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        $mime_type = mime_content_type($file['tmp_name']);
        
        if (!in_array($ext, $allowed_ext)) {
            $error_message = "Format non autorisé. Utilisez: JPG, PNG, GIF, WEBP";
        } elseif (!in_array($mime_type, $allowed_mime)) {
            $error_message = "Le fichier n'est pas une image valide.";
        } elseif ($file['size'] > 5 * 1024 * 1024) {
            $error_message = "Fichier trop volumineux (max 5MB)";
        } else {
            $upload_dir = 'uploads/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }
            
            $timestamp = time();
            $random = rand(10000, 99999);
            $image_name = 'product_' . $timestamp . '_' . $random . '.' . $ext;
            $upload_path = $upload_dir . $image_name;
            
            if (!move_uploaded_file($file['tmp_name'], $upload_path)) {
                $error_message = "Erreur lors de l'upload du fichier.";
            }
        }
    } else {
        $error_message = "Aucun fichier uploadé ou erreur lors de l'upload.";
    }
    
    if (empty($error_message) && !empty($image_name)) {
        try {
            $sql = "INSERT INTO produit (LIBELLE, DESCRIPTION, PRIX, REDUCTION, IMAGE, idc) 
                    VALUES (:libelle, :description, :prix, :reduction, :image, :idc)";

            $stmt = $pdo->prepare($sql);

            $stmt->bindParam(':libelle', $libelle);
            $stmt->bindParam(':description', $description);
            $stmt->bindParam(':prix', $prix);
            $stmt->bindParam(':reduction', $reduction);
            $stmt->bindParam(':image', $image_name);
            $stmt->bindParam(':idc', $categorie);

            $stmt->execute();

            echo "<div class='message-success'>✅ Le produit a été ajouté avec succès!<br>Image: " . htmlspecialchars($image_name) . "</div>";
        } catch (PDOException $e) {
            echo "<div class='message-error'>❌ Erreur : " . $e->getMessage() . "</div>";
        }
    } elseif (!empty($error_message)) {
        echo "<div class='message-error'>❌ " . htmlspecialchars($error_message) . "</div>";
    }
}
?>
