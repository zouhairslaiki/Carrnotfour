<?php
include('connect.php');
include('security.php');
secureSessionStart();

header('Content-Type: application/json');

if (!isset($_SESSION['admin_id'])) {
    echo json_encode(['success' => false, 'error' => 'Not authenticated']);
    exit();
}

function convertPrice($price, $currency = 'MAD') {
    $rates = [
        'MAD' => 1,
        'EUR' => 0.092,
        'USD' => 0.10,
        'GBP' => 0.078
    ];
    
    $symbols = [
        'MAD' => 'DH',
        'EUR' => '€',
        'USD' => '$',
        'GBP' => '£'
    ];
    
    $convertedPrice = $price * $rates[$currency];
    return [
        'amount' => number_format($convertedPrice, 2),
        'symbol' => $symbols[$currency],
        'code' => $currency
    ];
}

$admin_currency = $_SESSION['currency'] ?? 'MAD';

$user_id = $_GET['user_id'] ?? 0;

try {
    $user_stmt = $pdo->prepare("SELECT USERNAME, LOGIN FROM user WHERE IDU = ?");
    $user_stmt->execute([$user_id]);
    $user = $user_stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$user) {
        echo json_encode(['success' => false, 'error' => 'User not found']);
        exit();
    }
    
    $purchases_stmt = $pdo->prepare("
        SELECT 
            methode as method,
            adresse as address,
            ville as city,
            pf as amount,
            DATE_FORMAT(date_paiement, '%d/%m/%Y à %H:%i') as date
        FROM payer 
        WHERE id = ?
        ORDER BY date_paiement DESC
    ");
    $purchases_stmt->execute([$user_id]);
    $purchases = $purchases_stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($purchases as &$purchase) {
        $converted = convertPrice((float)$purchase['amount'], $admin_currency);
        $purchase['amount'] = $converted['amount'];
        $purchase['currency'] = $converted['symbol'];
    }
    
    echo json_encode([
        'success' => true,
        'username' => $user['USERNAME'] ?? $user['LOGIN'],
        'purchases' => $purchases
    ]);
    
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>
