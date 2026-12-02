<?php
header('Content-Type: application/json');
include('connect.php');

try {
    $count = $pdo->query('SELECT COUNT(*) FROM payer')->fetchColumn();
    
    $earnings = $pdo->query("
        SELECT DATE_FORMAT(date_paiement, '%Y-%m') as month, 
               SUM(pf) as total
        FROM payer
        WHERE date_paiement >= DATE_SUB(NOW(), INTERVAL 12 MONTH)
        GROUP BY DATE_FORMAT(date_paiement, '%Y-%m')
        ORDER BY month ASC
    ")->fetchAll(PDO::FETCH_ASSOC);
    
    if (empty($earnings)) {
        $earnings = $pdo->query("
            SELECT DATE_FORMAT(date_paiement, '%Y-%m') as month, 
                   SUM(pf) as total
            FROM payer
            GROUP BY DATE_FORMAT(date_paiement, '%Y-%m')
            ORDER BY month DESC
            LIMIT 12
        ")->fetchAll(PDO::FETCH_ASSOC);
        $earnings = array_reverse($earnings);
    }
    
    echo json_encode([
        'success' => true,
        'count' => $count,
        'earnings' => $earnings
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>
