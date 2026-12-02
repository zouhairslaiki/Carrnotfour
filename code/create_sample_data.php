<?php
include('connect.php');
session_start();

$count = $pdo->query('SELECT COUNT(*) FROM payer')->fetchColumn();

if ($count == 0) {
    echo "No payment data found. Creating sample data...<br>";
    
    $userId = $pdo->query('SELECT IDU FROM user LIMIT 1')->fetchColumn();
    
    if (!$userId) {
        die("Error: No users in database. Please create a user first.");
    }
    
    $stmt = $pdo->prepare("INSERT INTO payer (id, methode, adresse, ville, pf, currency, date_paiement) VALUES (?, ?, ?, ?, ?, ?, ?)");
    
    $payments = [
        ['Carte bancaire', '123 Rue de Paris', 'Paris', 150.00, 'DATE_SUB(NOW(), INTERVAL 5 MONTH)'],
        ['PayPal', '456 Avenue des Champs', 'Lyon', 320.50, 'DATE_SUB(NOW(), INTERVAL 4 MONTH)'],
        ['Carte bancaire', '789 Boulevard Saint-Michel', 'Marseille', 275.30, 'DATE_SUB(NOW(), INTERVAL 3 MONTH)'],
        ['Carte bancaire', '321 Rue Victor Hugo', 'Toulouse', 450.00, 'DATE_SUB(NOW(), INTERVAL 2 MONTH)'],
        ['PayPal', '654 Avenue Foch', 'Nice', 380.75, 'DATE_SUB(NOW(), INTERVAL 1 MONTH)'],
        ['Carte bancaire', '987 Rue de la République', 'Paris', 520.00, 'NOW()'],
    ];
    
    foreach ($payments as $payment) {
        $pdo->query("INSERT INTO payer (id, methode, adresse, ville, pf, currency, date_paiement) VALUES (
            {$userId},
            '{$payment[0]}',
            '{$payment[1]}',
            '{$payment[2]}',
            {$payment[3]},
            'EUR',
            {$payment[4]}
        )");
    }
    
    echo "✅ Sample payment data created!<br>";
} else {
    echo "✅ Payment data exists ($count records)<br>";
}

echo "<br><a href='voir_user.php'>Go to User Management →</a>";
?>
