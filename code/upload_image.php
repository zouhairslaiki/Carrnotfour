<?php
include('connect.php');
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: Carrnotfour/code/login_admin.php");
    exit();
}

$admin_id = $_SESSION['admin_id'];
$message = '';
$uploaded_image = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['image'])) {
    $file = $_FILES['image'];
    
    if ($file['error'] === UPLOAD_ERR_OK) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $allowed_mime = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        
        $filename = basename($file['name']);
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        $mime_type = mime_content_type($file['tmp_name']);
        
        if (!in_array($ext, $allowed)) {
            $message = "❌ Format non autorisé. Utilisez: JPG, PNG, GIF, WEBP";
        } elseif (!in_array($mime_type, $allowed_mime)) {
            $message = "❌ Le fichier n'est pas une image valide.";
        } elseif ($file['size'] > 5 * 1024 * 1024) {
            $message = "❌ Fichier trop volumineux (max 5MB)";
        } else {
            $upload_dir = 'Carrnotfour/code/uploads/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }
            
            $timestamp = time();
            $random = rand(10000, 99999);
            $unique_name = 'admin_' . $admin_id . '_' . $timestamp . '_' . $random . '.' . $ext;
            $upload_path = $upload_dir . $unique_name;
            $db_path = 'Carrnotfour/code/uploads/' . $unique_name;
            
            if (move_uploaded_file($file['tmp_name'], $upload_path)) {
                try {
                    $stmt = $pdo->prepare("
                        INSERT INTO gallery (admin_id, image_name, image_path, upload_date, file_size, file_type) 
                        VALUES (?, ?, ?, NOW(), ?, ?)
                    ");
                    $stmt->execute([
                        $admin_id,
                        $unique_name,
                        $db_path,
                        $file['size'],
                        $mime_type
                    ]);
                    
                    $message = "✅ Image uploadée avec succès!";
                    $uploaded_image = $unique_name;
                } catch (PDOException $e) {
                    $message = "✅ Image sauvegardée mais erreur base de données: " . $e->getMessage();
                }
            } else {
                $message = "❌ Erreur lors de l'upload du fichier.";
            }
        }
    } else {
        $error_messages = [
            UPLOAD_ERR_INI_SIZE => "Fichier dépasse la taille max ini_size",
            UPLOAD_ERR_FORM_SIZE => "Fichier dépasse la taille max du formulaire",
            UPLOAD_ERR_PARTIAL => "Fichier partiellement uploadé",
            UPLOAD_ERR_NO_FILE => "Aucun fichier uploadé",
            UPLOAD_ERR_NO_TMP_DIR => "Dossier temporaire manquant",
            UPLOAD_ERR_CANT_WRITE => "Erreur d'écriture disque",
            UPLOAD_ERR_EXTENSION => "Extension PHP bloquée"
        ];
        $message = "❌ Erreur: " . ($error_messages[$file['error']] ?? "Erreur inconnue");
    }
}

try {
    $images = $pdo->prepare("SELECT * FROM gallery WHERE admin_id = ? ORDER BY upload_date DESC LIMIT 50");
    $images->execute([$admin_id]);
    $userImages = $images->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $userImages = [];
    if (empty($message)) {
        $message = "Note: La table gallery n'existe pas encore. Créez-la en phpMyAdmin.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galerie d'Images</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .gallery-container {
            max-width: 1000px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .upload-section {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }

        .upload-section h2 {
            color: #6366f1;
            margin-bottom: 20px;
        }

        .upload-area {
            border: 3px dashed #6366f1;
            border-radius: 12px;
            padding: 40px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
            background: #f8fafc;
        }

        .upload-area:hover {
            border-color: #ec4899;
            background: #fff5f7;
        }

        .upload-area.dragover {
            border-color: #10b981;
            background: #f0fdf4;
        }

        .upload-icon {
            font-size: 48px;
            margin-bottom: 15px;
        }

        .upload-text {
            color: #333;
            font-size: 16px;
            margin-bottom: 10px;
        }

        .upload-hint {
            color: #64748b;
            font-size: 14px;
        }

        #fileInput {
            display: none;
        }

        .message {
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
            font-weight: 500;
        }

        .message.success {
            background: #d1fae5;
            color: #065f46;
        }

        .message.error {
            background: #fee2e2;
            color: #7f1d1d;
        }

        .file-info {
            background: #f0f9ff;
            border-left: 4px solid #0ea5e9;
            padding: 15px;
            border-radius: 8px;
            margin-top: 20px;
            font-size: 14px;
        }

        .gallery-section {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .gallery-section h2 {
            color: #333;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e2e8f0;
        }

        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }

        .gallery-item {
            position: relative;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            transition: all 0.3s;
        }

        .gallery-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }

        .gallery-item img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            display: block;
        }

        .gallery-info {
            padding: 12px;
            background: #f8fafc;
            font-size: 12px;
            color: #64748b;
        }

        .gallery-name {
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 5px;
            word-break: break-all;
        }

        .empty-state {
            text-align: center;
            padding: 40px;
            color: #64748b;
        }

        .empty-icon {
            font-size: 48px;
            margin-bottom: 15px;
        }

        .naming-guide {
            background: #fef3c7;
            border-left: 4px solid #f59e0b;
            padding: 20px;
            border-radius: 8px;
            margin-top: 30px;
        }

        .naming-guide h3 {
            color: #92400e;
            margin-top: 0;
        }

        .naming-guide code {
            background: #fff7ed;
            padding: 2px 6px;
            border-radius: 4px;
            font-family: monospace;
            color: #b45309;
        }

        @media (max-width: 768px) {
            .gallery-grid {
                grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            }

            .upload-area {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="gallery-container">
        <div class="upload-section">
            <h2>📸 Uploader une Image</h2>

            <?php if ($message): ?>
                <div class="message <?php echo (strpos($message, '✅') !== false || strpos($message, '✓') !== false) ? 'success' : 'error'; ?>">
                    <?= htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">
                <div class="upload-area" id="uploadArea">
                    <div class="upload-icon">📁</div>
                    <div class="upload-text">Cliquez ou déposez votre image ici</div>
                    <div class="upload-hint">JPG, PNG, GIF, WEBP - Max 5MB</div>
                    <input type="file" id="fileInput" name="image" accept="image/*" required>
                </div>
            </form>

            <div class="file-info">
                <strong>💡 Format des Noms de Fichiers:</strong><br>
                Les images sont sauvegardées avec le format: <code>admin_ID_timestamp_random.extension</code><br>
                Exemple: <code>admin_1_1673001234_4782.jpg</code><br>
                <strong>admin_ID</strong> = Votre ID admin<br>
                <strong>timestamp</strong> = Date/heure d'upload<br>
                <strong>random</strong> = Nombre aléatoire pour l'unicité
            </div>
        </div>

        <div class="naming-guide">
            <h3>📝 Guide de Nomination des Images</h3>
            <p><strong>Format Standard:</strong> <code>admin_[ADMIN_ID]_[TIMESTAMP]_[RANDOM].[EXT]</code></p>
            <ul>
                <li><code>[ADMIN_ID]</code> = ID de l'administrateur (ex: 1)</li>
                <li><code>[TIMESTAMP]</code> = Unix timestamp (ex: 1673001234)</li>
                <li><code>[RANDOM]</code> = Nombre aléatoire 4 chiffres (ex: 4782)</li>
                <li><code>[EXT]</code> = Extension (jpg, png, gif, webp)</li>
            </ul>
            <p><strong>Avantage:</strong> Chaque image a un nom unique, impossible à dupliquer!</p>
        </div>

        <div class="gallery-section">
            <h2>🖼️ Mes Images</h2>
            
            <?php if (count($userImages) > 0): ?>
                <div class="gallery-grid">
                    <?php foreach ($userImages as $image): ?>
                        <div class="gallery-item">
                            <img src="<?= htmlspecialchars($image['image_path']); ?>" alt="<?= htmlspecialchars($image['image_name']); ?>">
                            <div class="gallery-info">
                                <div class="gallery-name"><?= htmlspecialchars($image['image_name']); ?></div>
                                <div><?= date('d/m/Y H:i', strtotime($image['upload_date'])); ?></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <div class="empty-icon">📷</div>
                    <p>Vous n'avez pas encore d'images uploadées.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        const uploadArea = document.getElementById('uploadArea');
        const fileInput = document.getElementById('fileInput');

        uploadArea.addEventListener('click', () => fileInput.click());

        uploadArea.addEventListener('dragover', (e) => {
            e.preventDefault();
            uploadArea.classList.add('dragover');
        });

        uploadArea.addEventListener('dragleave', () => {
            uploadArea.classList.remove('dragover');
        });

        uploadArea.addEventListener('drop', (e) => {
            e.preventDefault();
            uploadArea.classList.remove('dragover');
            fileInput.files = e.dataTransfer.files;
            if (fileInput.files.length > 0) {
                fileInput.form.submit();
            }
        });

        fileInput.addEventListener('change', (e) => {
            if (e.target.files.length > 0) {
                const filename = e.target.files[0].name;
                document.querySelector('.upload-text').textContent = '✓ ' + filename;
            }
        });
    </script>
</body>
</html>
