<?php
session_start();
include('connect.php');

if (!isset($_SESSION['admin_id'])) {
    die('Please login as admin first');
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Chart Debug</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
            background: #f5f5f5;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
        }
        .chart-box {
            background: white;
            padding: 20px;
            border: 2px solid #667eea;
            border-radius: 10px;
            margin: 20px 0;
        }
        .info {
            background: #e3f2fd;
            padding: 15px;
            border-radius: 5px;
            margin: 10px 0;
        }
        pre {
            background: #f5f5f5;
            padding: 10px;
            border-radius: 5px;
            overflow-x: auto;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📊 Chart Debugging</h1>
        
        <?php
        try {
            $count = $pdo->query('SELECT COUNT(*) FROM payer')->fetchColumn();
            echo "<div class='info'><strong>✅ Payer table exists</strong><br>";
            echo "Total rows: <strong>$count</strong></div>";
            
            if ($count > 0) {
                $sample = $pdo->query('SELECT * FROM payer LIMIT 1')->fetch(PDO::FETCH_ASSOC);
                echo "<div class='info'><strong>Sample row:</strong><pre>" . print_r($sample, true) . "</pre></div>";
                
                $earnings_data = $pdo->query("
                    SELECT DATE_FORMAT(date_paiement, '%Y-%m') as month, 
                           SUM(pf) as total,
                           COUNT(*) as orders
                    FROM payer
                    WHERE date_paiement >= DATE_SUB(NOW(), INTERVAL 12 MONTH)
                    GROUP BY DATE_FORMAT(date_paiement, '%Y-%m')
                    ORDER BY month ASC
                ")->fetchAll(PDO::FETCH_ASSOC);
                
                echo "<div class='info'><strong>Earnings data (last 12 months):</strong><pre>" . print_r($earnings_data, true) . "</pre></div>";
                
                if (empty($earnings_data)) {
                    echo "<div class='info' style='background: #fff3cd;'><strong>⚠️ No data in last 12 months!</strong><br>";
                    echo "Let me check all data...</div>";
                    
                    $all_data = $pdo->query("
                        SELECT DATE_FORMAT(date_paiement, '%Y-%m') as month, 
                               SUM(pf) as total,
                               COUNT(*) as orders
                        FROM payer
                        GROUP BY DATE_FORMAT(date_paiement, '%Y-%m')
                        ORDER BY month DESC
                        LIMIT 12
                    ")->fetchAll(PDO::FETCH_ASSOC);
                    
                    echo "<div class='info'><strong>All earnings data (last 12 entries):</strong><pre>" . print_r($all_data, true) . "</pre></div>";
                    $earnings_data = array_reverse($all_data); // Use this data
                }
            } else {
                echo "<div class='info' style='background: #ffebee;'><strong>❌ No payment data!</strong><br>";
                echo "Add test data or make a purchase first.</div>";
                
                echo "<div class='info'><strong>Using sample data for testing...</strong></div>";
                $earnings_data = [
                    ['month' => date('Y-m', strtotime('-5 months')), 'total' => '150.00'],
                    ['month' => date('Y-m', strtotime('-4 months')), 'total' => '320.50'],
                    ['month' => date('Y-m', strtotime('-3 months')), 'total' => '275.30'],
                    ['month' => date('Y-m', strtotime('-2 months')), 'total' => '450.00'],
                    ['month' => date('Y-m', strtotime('-1 month')), 'total' => '380.75'],
                    ['month' => date('Y-m'), 'total' => '520.00'],
                ];
            }
        } catch (Exception $e) {
            echo "<div class='info' style='background: #ffebee;'><strong>❌ Error:</strong> " . $e->getMessage() . "</div>";
            $earnings_data = [];
        }
        ?>
        
        <div class="chart-box">
            <h2>📈 Earnings Chart Test</h2>
            <div style="position: relative; height: 400px;">
                <canvas id="earningsChart"></canvas>
            </div>
        </div>
        
        <a href="voir_user.php" style="display: inline-block; background: #667eea; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin-top: 20px;">← Back to User Management</a>
    </div>

    <script>
        console.log('Chart.js loaded:', typeof Chart !== 'undefined');
        
        const earningsData = <?php echo json_encode($earnings_data); ?>;
        console.log('Raw data:', earningsData);
        
        if (!earningsData || earningsData.length === 0) {
            document.getElementById('earningsChart').parentElement.innerHTML = 
                '<p style="text-align: center; padding: 50px; color: #999;">❌ No data available</p>';
        } else {
            const months = earningsData.map(d => {
                const date = new Date(d.month + '-01');
                return date.toLocaleDateString('fr-FR', { month: 'short', year: 'numeric' });
            });
            const earnings = earningsData.map(d => parseFloat(d.total));
            
            console.log('Months:', months);
            console.log('Earnings:', earnings);
            
            try {
                const ctx = document.getElementById('earningsChart');
                if (!ctx) {
                    throw new Error('Canvas element not found!');
                }
                
                const chart = new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: months,
                        datasets: [{
                            label: 'Revenus (€)',
                            data: earnings,
                            borderColor: 'rgb(102, 126, 234)',
                            backgroundColor: 'rgba(102, 126, 234, 0.1)',
                            tension: 0.4,
                            fill: true,
                            pointRadius: 6,
                            pointHoverRadius: 8,
                            pointBackgroundColor: 'rgb(102, 126, 234)',
                            pointBorderColor: '#fff',
                            pointBorderWidth: 2
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: true,
                                position: 'top'
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        return 'Revenus: ' + context.parsed.y.toFixed(2) + ' €';
                                    }
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    callback: function(value) {
                                        return value.toFixed(0) + ' €';
                                    }
                                }
                            }
                        }
                    }
                });
                
                console.log('✅ Chart created successfully!', chart);
            } catch (error) {
                console.error('❌ Chart creation failed:', error);
                document.getElementById('earningsChart').parentElement.innerHTML = 
                    '<p style="text-align: center; padding: 50px; color: red;">Error: ' + error.message + '</p>';
            }
        }
    </script>
</body>
</html>
