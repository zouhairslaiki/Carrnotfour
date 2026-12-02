<?php
include('connect.php');
include('translations.php');
include('countries_currencies.php');

session_start();

$userCurrency = $_SESSION['currency'] ?? 'EUR';
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT produit, prix, idp FROM panier WHERE ID = ?");
$stmt->execute([$user_id]);
$panier = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="<?= isset($_SESSION['language']) ? $_SESSION['language'] : 'fr' ?>" data-theme="<?= isset($_SESSION['dark_mode']) && $_SESSION['dark_mode'] == 1 ? 'dark' : 'light' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Panier</title>
    <link rel="stylesheet" href="dark-mode.css">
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

        .product-item {
            background: #fff;
            padding: 20px;
            margin: 10px 0;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .product-item h3 {
            color: #333;
            font-size: 1.5em;
        }

        .price {
            font-weight: bold;
            color: #2e8b57;
        }
    </style>
</head>
<body>

<div class="container">
    <h2><?= t('my_cart') ?></h2>
    <div class="products-container">
        <?php foreach ($panier as $item): 
            $convertedPrice = convertCurrency($item['prix'], 'EUR', $userCurrency);
        ?>
            <div class="product-item">
                <h3><?= htmlspecialchars($item['produit']); ?></h3>
                <p class="price"><?= formatPrice($convertedPrice, $userCurrency); ?></p>
                <p><a href="ajouter_panier.php?idp=<?= $item['idp']; ?>" class="btn">🗑️ <?= t('remove') ?></a></p>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<script src="theme-language.js"></script>
<script>
    <?php if (isset($_SESSION['dark_mode']) && $_SESSION['dark_mode'] == 1): ?>
        localStorage.setItem('theme', 'dark');
    <?php endif; ?>
    
    <?php if (isset($_SESSION['language'])): ?>
        localStorage.setItem('language', '<?= $_SESSION['language'] ?>');
    <?php endif; ?>
</script>

</body>
</html>
