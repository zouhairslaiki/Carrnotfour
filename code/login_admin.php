<?php
include('connect.php');

$error = '';

session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login']);
    $pwd = $_POST['pwd'];

    if (empty($login) || empty($pwd)) {
        $error = "Tous les champs sont obligatoires.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM admin WHERE LOGIN = ?");
        $stmt->execute([$login]);

        if ($stmt->rowCount() > 0) {
            $admin = $stmt->fetch(PDO::FETCH_ASSOC);
            
            $password_valid = false;
            if (password_verify($pwd, $admin['PWD'])) {
                $password_valid = true;
            } elseif ($admin['PWD'] === $pwd) {
                $password_valid = true;
                $hashed_pwd = password_hash($pwd, PASSWORD_BCRYPT);
                $update_stmt = $pdo->prepare("UPDATE admin SET PWD = ? WHERE ID = ?");
                $update_stmt->execute([$hashed_pwd, $admin['ID']]);
            }
            
            if ($password_valid) {
                $_SESSION['admin_id'] = $admin['ID'];

                header("Location: admin.html");
                exit();
            } else {
                $error = "Login ou mot de passe incorrect.";
            }
        } else {
            $error = "Login ou mot de passe incorrect.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion Admin</title>
    <style>
        /* Styles pour la page */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }
        .container {
            width: 50%;
            margin: 50px auto;
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        .input-field {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border-radius: 4px;
            border: 1px solid #ccc;
        }
        .btn {
            background-color: #2e8b57;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .btn:hover {
            background-color: #276e4b;
        }   
        .error {
            color: red; 
        }
        .password-container {
            position: relative;
        }
        .toggle-password {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            font-size: 1.2em;
            padding: 5px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Connexion Admin</h2>

    <?php if (!empty($error)): ?>
        <p class="error"><?= $error; ?></p>
    <?php endif; ?>

    <form action="login_admin.php" method="POST">
        <label for="login">Login</label>
        <input type="text" name="login" id="login" class="input-field" required>

        <label for="pwd">Mot de passe</label>
        <div class="password-container">
            <input type="password" name="pwd" id="pwd" class="input-field" required>
            <button type="button" class="toggle-password" onclick="togglePasswordVisibility()">👁️</button>
        </div>

        <button type="submit" class="btn">Se connecter</button>
    </form>
</div>

<script>
function togglePasswordVisibility() {
    const field = document.getElementById('pwd');
    const button = document.querySelector('.toggle-password');
    if (field.type === 'password') {
        field.type = 'text';
        button.textContent = '🙈';
    } else {
        field.type = 'password';
        button.textContent = '👁️';
    }
}
</script>

</body>
</html>
