<?php
include('connect.php');

try {
    $count = $pdo->query('SELECT COUNT(*) FROM payer')->fetchColumn();
    echo "Payer table rows: $count\n\n";
    
    if ($count > 0) {
        $sample = $pdo->query('SELECT * FROM payer LIMIT 1')->fetch(PDO::FETCH_ASSOC);
        echo "Sample row:\n";
        print_r($sample);
        
        $result = $pdo->query("SHOW COLUMNS FROM payer LIKE 'date_paiement'")->fetch();
        if ($result) {
            echo "\n\ndate_paiement column exists\n";
        } else {
            echo "\n\nWARNING: date_paiement column NOT found!\n";
        }
        
        $earnings = $pdo->query("
            SELECT DATE_FORMAT(date_paiement, '%Y-%m') as month, 
                   SUM(pf) as total
            FROM payer
            WHERE date_paiement >= DATE_SUB(NOW(), INTERVAL 12 MONTH)
            GROUP BY DATE_FORMAT(date_paiement, '%Y-%m')
            ORDER BY month ASC
        ")->fetchAll(PDO::FETCH_ASSOC);
        
        echo "\n\nEarnings data:\n";
        print_r($earnings);
    } else {
        echo "No data in payer table - chart will be empty\n";
    }
} catch(Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
