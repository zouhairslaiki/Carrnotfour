<?php
include('connect.php');

$utilisateurs = $pdo->query('SELECT * FROM user')->fetchAll(PDO::FETCH_ASSOC);

if (isset($_GET['delete_id'])) {
    $delete_id = (int) $_GET['delete_id'];

    $stmt = $pdo->prepare('DELETE FROM user WHERE IDU = ?');
    $stmt->execute([$delete_id]);

    header('Location: supp_user.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Utilisateurs</title>
    <style>
        /* Styles pour la page */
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

        .users-container {
            margin-top: 30px;
        }

        .user-item {
            background: #fff;
            padding: 20px;
            margin: 10px 0;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .user-item h3 {
            color: #333;
            font-size: 1.5em;
        }

        .user-item p {
            color: #666;
        }

        .username {
            font-weight: bold;
            color: #2e8b57;
        }

        .btn-supprimer {
            background-color: #d9534f;
            color: white;
            padding: 8px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .btn-supprimer:hover {
            background-color: #c9302c;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="users-container">
        <h2>Utilisateurs</h2>
        <?php foreach ($utilisateurs as $utilisateur): ?>
            <div class="user-item">
                <div>
                    <h3 class="username"><?= htmlspecialchars($utilisateur['LOGIN']); ?></h3>
                    <p>Mot de passe: <?= htmlspecialchars($utilisateur['PWD']); ?></p>
                </div>
                <div>
                    <form action="supp_user.php" method="get" style="display:inline;">
                        <input type="hidden" name="delete_id" value="<?= $utilisateur['IDU']; ?>">
                        <button type="submit" class="btn-supprimer">Supprimer</button>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

</body>
</html>
