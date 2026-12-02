<?php
include('connect.php');

echo "<h2>Database Connection Test</h2>";

try {
    $tables = $pdo->query("SHOW TABLES LIKE 'payer'")->fetchAll();
    echo "Payer table exists: " . (count($tables) > 0 ? "YES" : "NO") . "<br>";
    
    $count = $pdo->query('SELECT COUNT(*) FROM payer')->fetchColumn();
    echo "Total payments: <strong>$count</strong><br><br>";
    
    if ($count > 0) {
        echo "<h3>All Payments:</h3>";
        $all = $pdo->query('SELECT * FROM payer ORDER BY date_paiement DESC')->fetchAll(PDO::FETCH_ASSOC);
        echo "<pre>";
        print_r($all);
        echo "</pre>";
        
        echo "<h3>Earnings Data (what chart uses):</h3>";
        $earnings_data = $pdo->query("
            SELECT DATE_FORMAT(date_paiement, '%Y-%m') as month, 
                   SUM(pf) as total
            FROM payer
            WHERE date_paiement >= DATE_SUB(NOW(), INTERVAL 12 MONTH)
            GROUP BY DATE_FORMAT(date_paiement, '%Y-%m')
            ORDER BY month ASC
        ")->fetchAll(PDO::FETCH_ASSOC);
        
        echo "<pre>";
        print_r($earnings_data);
        echo "</pre>";
        
        echo "<h3>JSON for JavaScript:</h3>";
        echo "<pre>" . json_encode($earnings_data) . "</pre>";
    } else {
        echo "<p style='color: red;'>NO PAYMENT DATA! Run create_sample_data.php first.</p>";
    }
    
} catch(Exception $e) {
    echo "<p style='color: red;'>ERROR: " . $e->getMessage() . "</p>";
}

echo "<br><a href='create_sample_data.php'>Create Sample Data</a> | ";
echo "<a href='voir_user.php'>Go to User Management</a>";
?>
