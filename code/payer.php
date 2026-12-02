<?php
include('connect.php');

session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$error = '';
$success_message = '';

$total_price = 0;

$stmt_cart = $pdo->prepare("SELECT prix FROM panier WHERE ID = ? AND paid = FALSE");
$stmt_cart->execute([$user_id]);
$cart_items = $stmt_cart->fetchAll(PDO::FETCH_ASSOC);

foreach ($cart_items as $item) {
    $total_price += $item['prix']; 
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ville = trim($_POST['ville']);
    $adresse = trim($_POST['adresse']);
    $code_postal = trim($_POST['code_postal']);
    $methode = $_POST['methode'];

    if (empty($ville) || empty($adresse) || empty($code_postal) || empty($methode)) {
        $error = "Tous les champs sont obligatoires.";
    } else if ($methode == "Paiement par carte") {
        $card_number = isset($_POST['card_number']) ? trim($_POST['card_number']) : '';
        $card_expiry = isset($_POST['card_expiry']) ? trim($_POST['card_expiry']) : '';
        $card_cvv = isset($_POST['card_cvv']) ? trim($_POST['card_cvv']) : '';
        $card_name = isset($_POST['card_name']) ? trim($_POST['card_name']) : '';

        if (empty($card_number) || empty($card_expiry) || empty($card_cvv) || empty($card_name)) {
            $error = "Veuillez remplir tous les détails de la carte.";
        } else if (strlen($card_number) < 13) {
            $error = "Le numéro de carte invalide.";
        } else if (!preg_match('/^\d{2}\/\d{2}$/', $card_expiry)) {
            $error = "Format expiration invalide (MM/YY).";
        } else if (strlen($card_cvv) < 3) {
            $error = "CVV invalide.";
        } else {
            $stmt = $pdo->prepare("INSERT INTO payer (id, ville, adresse, cp, methode, pf, card_number, card_expiry, card_cvv, card_name) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$user_id, $ville, $adresse, $code_postal, $methode, $total_price, $card_number, $card_expiry, $card_cvv, $card_name]);

            $stmt_update_cart = $pdo->prepare("UPDATE panier SET paid = TRUE WHERE ID = ?");
            $stmt_update_cart->execute([$user_id]);

            $success_message = "Paiement par carte enregistré! Total: €" . number_format($total_price, 2);
            header("refresh:2;url=clientcat.php");
            exit();
        }
    } else {
        $stmt = $pdo->prepare("INSERT INTO payer (id, ville, adresse, cp, methode, pf) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$user_id, $ville, $adresse, $code_postal, $methode, $total_price]);

        $stmt_update_cart = $pdo->prepare("UPDATE panier SET paid = TRUE WHERE ID = ?");
        $stmt_update_cart->execute([$user_id]);

        $success_message = "Vos informations de paiement ont été enregistrées avec succès. Le prix total de votre panier est de €" . number_format($total_price, 2);

        header("refresh:2;url=clientcat.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paiement - CarrNotFour</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            color: #333;
            padding: 20px;
        }

        .navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            position: sticky;
            top: 0;
            z-index: 100;
            flex-wrap: wrap;
            gap: 15px;
            margin: -20px -20px 40px -20px;
        }

        .navbar h1 {
            font-size: 1.8rem;
            margin: 0;
        }

        .nav-links {
            display: flex;
            gap: 15px;
            align-items: center;
            flex-wrap: wrap;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            padding: 8px 16px;
            border-radius: 6px;
            transition: all 0.3s;
            font-weight: 500;
            font-size: 0.95rem;
        }

        .nav-links a:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
        }

        .payment-form-section {
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            border-left: 5px solid #667eea;
        }

        .order-summary-section {
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            border-left: 5px solid #764ba2;
            height: fit-content;
        }

        h2 {
            color: #667eea;
            margin-bottom: 25px;
            font-size: 1.8rem;
            padding-bottom: 15px;
            border-bottom: 2px solid #f0f0f0;
        }

        .section-title {
            color: #333;
            font-size: 1.1rem;
            font-weight: 600;
            margin-top: 25px;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #667eea;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
            font-size: 0.95rem;
        }

        input[type="text"],
        input[type="email"],
        input[type="tel"],
        select {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 1rem;
            font-family: inherit;
            transition: all 0.3s;
        }

        input[type="text"]:focus,
        input[type="email"]:focus,
        input[type="tel"]:focus,
        select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .payment-methods {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-top: 15px;
        }

        .payment-option {
            position: relative;
            cursor: pointer;
            margin-bottom: 0;
        }

        .payment-option input[type="radio"] {
            position: absolute;
            opacity: 0;
            cursor: pointer;
            width: 100%;
            height: 100%;
            margin: 0;
            top: 0;
            left: 0;
            z-index: 1;
        }

        .payment-option label {
            display: block;
            padding: 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            background: white;
            margin: 0;
            font-weight: 500;
            user-select: none;
        }

        .payment-option input[type="radio"]:checked + label {
            border-color: #667eea;
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
            font-weight: 600;
            transform: scale(1.02);
        }

        .submit-btn {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 30px;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        }

        .back-btn {
            display: inline-block;
            background: #6b7280;
            color: white;
            padding: 10px 20px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
            margin-bottom: 20px;
            transition: all 0.3s;
        }

        .back-btn:hover {
            background: #5a6370;
        }

        /* Order Summary */
        .order-item {
            padding: 15px 0;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .order-item:last-child {
            border-bottom: none;
        }

        .item-name {
            font-weight: 500;
            color: #333;
        }

        .item-price {
            color: #764ba2;
            font-weight: 600;
        }

        .total-section {
            background: #f9f9f9;
            padding: 20px;
            border-radius: 8px;
            margin-top: 20px;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
        }

        .total-label {
            font-weight: 600;
            color: #333;
        }

        .final-total {
            font-size: 1.8rem;
            font-weight: bold;
            color: #667eea;
            padding-top: 10px;
            border-top: 2px solid #ddd;
        }

        .error {
            background: #fee2e2;
            color: #7f1d1d;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid #dc2626;
        }

        .success {
            background: #d1fae5;
            color: #065f46;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid #10b981;
        }

        @media (max-width: 768px) {
            .container {
                grid-template-columns: 1fr;
            }

            .payment-methods {
                grid-template-columns: 1fr;
            }

            .navbar {
                padding: 15px 20px;
            }
        }
    </style>
</head>
<body>

<div class="navbar">
    <a href="clientcat.php" style="text-decoration: none; color: inherit;"><h1>🛒 CarrNotFour</h1></a>
    <div class="nav-links">
        <a href="cart.php">← Retour au Panier</a>
    </div>
</div>

<div class="container">
    
    <div class="payment-form-section">
        <a href="cart.php" class="back-btn">← Retour au Panier</a>
        <h2>💳 Informations de Paiement</h2>

        <?php if (!empty($error)): ?>
            <div class="error">⚠️ <?= htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <?php if (!empty($success_message)): ?>
            <div class="success">✓ <?= htmlspecialchars($success_message); ?></div>
        <?php endif; ?>

        <form action="payer.php" method="POST">
            <div class="section-title">📍 Adresse de Livraison</div>
            
            <div class="form-group">
                <label for="adresse">Adresse</label>
                <input type="text" name="adresse" id="adresse" placeholder="Ex: 123 Rue de la Paix" required>
            </div>

            <div class="form-group">
                <label for="code_postal">Code Postal</label>
                <input type="text" name="code_postal" id="code_postal" placeholder="Ex: 75000" required>
            </div>

            <div class="form-group">
                <label for="ville">Ville</label>
                <input type="text" name="ville" id="ville" placeholder="Ex: Paris" required>
            </div>

            <div class="section-title">💰 Méthode de Paiement</div>
            
            <div class="payment-methods">
                <div class="payment-option">
                    <input type="radio" name="methode" id="cash" value="Payer en espèce à la livraison" checked onchange="toggleCardFields()">
                    <label for="cash">💵 Espèces à la Livraison</label>
                </div>
                <div class="payment-option">
                    <input type="radio" name="methode" id="card" value="Paiement par carte" onchange="toggleCardFields()">
                    <label for="card">💳 Carte Bancaire</label>
                </div>
            </div>

            <div id="card-details" style="display: none; margin-top: 20px; padding: 20px; background: #f9f9f9; border-radius: 8px; border-left: 4px solid #667eea;">
                <div class="section-title">💳 Détails de la Carte</div>
                
                <div class="form-group">
                    <label for="card_number">Numéro de Carte</label>
                    <input type="text" name="card_number" id="card_number" placeholder="1234 5678 9012 3456" maxlength="19">
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div class="form-group">
                        <label for="card_expiry">Expiration (MM/YY)</label>
                        <input type="text" name="card_expiry" id="card_expiry" placeholder="12/25" maxlength="5">
                    </div>
                    <div class="form-group">
                        <label for="card_cvv">CVV</label>
                        <input type="text" name="card_cvv" id="card_cvv" placeholder="123" maxlength="4">
                    </div>
                </div>

                <div class="form-group">
                    <label for="card_name">Titulaire de la Carte</label>
                    <input type="text" name="card_name" id="card_name" placeholder="JOHN DOE">
                </div>
            </div>

            <button type="submit" class="submit-btn">✓ Confirmer le Paiement</button>
        </form>
    </div>

    <div class="order-summary-section">
        <h2>📦 Résumé de la Commande</h2>
        
        <div>
            <?php if (count($cart_items) > 0): ?>
                <?php foreach ($cart_items as $item): ?>
                    <div class="order-item">
                        <span class="item-name">Article</span>
                        <span class="item-price">€<?= number_format($item['prix'], 2); ?></span>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="text-align: center; color: #999;">Aucun article dans le panier</p>
            <?php endif; ?>
        </div>

        <div class="total-section">
            <div class="total-row">
                <span class="total-label">Sous-total</span>
                <span>€<?= number_format($total_price, 2); ?></span>
            </div>
            <div class="total-row">
                <span class="total-label">Frais de port</span>
                <span>€0.00</span>
            </div>
            <div class="total-row">
                <span class="total-label">TVA (0%)</span>
                <span>€0.00</span>
            </div>
            <div class="total-row final-total" style="margin-top: 15px; padding-top: 15px;">
                <span>TOTAL</span>
                <span>€<?= number_format($total_price, 2); ?></span>
            </div>
        </div>

        <div style="margin-top: 20px; padding: 15px; background: #f0f0f0; border-radius: 8px; text-align: center; font-size: 0.9rem; color: #666;">
            ✓ Commande sécurisée<br>
            ✓ Livraison rapide<br>
            ✓ Satisfait ou remboursé
        </div>
    </div>
</div>

<script>
function toggleCardFields() {
    const cardRadio = document.getElementById('card');
    const cardDetails = document.getElementById('card-details');
    const cardInputs = cardDetails.querySelectorAll('input');
    
    if (cardRadio.checked) {
        cardDetails.style.display = 'block';
        cardInputs.forEach(input => {
            input.required = true;
        });
    } else {
        cardDetails.style.display = 'none';
        cardInputs.forEach(input => {
            input.required = false;
            input.value = ''; 
        });
    }
}

document.addEventListener('DOMContentLoaded', function() {
    const cardNumberInput = document.getElementById('card_number');
    if (cardNumberInput) {
        cardNumberInput.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\s/g, '');
            let formattedValue = value.replace(/(\d{4})/g, '$1 ').trim();
            e.target.value = formattedValue;
        });
    }
    
    const expiryInput = document.getElementById('card_expiry');
    if (expiryInput) {
        expiryInput.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length >= 2) {
                value = value.substring(0, 2) + '/' + value.substring(2, 4);
            }
            e.target.value = value;
        });
    }
    
    const cvvInput = document.getElementById('card_cvv');
    if (cvvInput) {
        cvvInput.addEventListener('input', function(e) {
            e.target.value = e.target.value.replace(/\D/g, '');
        });
    }
    
    const nameInput = document.getElementById('card_name');
    if (nameInput) {
        nameInput.addEventListener('input', function(e) {
            e.target.value = e.target.value.toUpperCase();
        });
    }
});
</script>

</body>
</html>
