<?php
session_start();
require_once 'countries_currencies.php';

echo "<h2>Session Information</h2>";
echo "<pre>";
echo "Currency in session: " . ($_SESSION['currency'] ?? 'NOT SET') . "\n";
echo "Country in session: " . ($_SESSION['country'] ?? 'NOT SET') . "\n";
echo "User ID: " . ($_SESSION['IDU'] ?? 'NOT LOGGED IN') . "\n";
echo "</pre>";

if (isset($_SESSION['IDU'])) {
    require_once 'connect.php';
    $pdo = connect();
    
    $stmt = $pdo->prepare("SELECT country, currency, NOM, PRENOM FROM user WHERE IDU = ?");
    $stmt->execute([$_SESSION['IDU']]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    echo "<h2>Database Information</h2>";
    echo "<pre>";
    echo "User: " . $user['PRENOM'] . " " . $user['NOM'] . "\n";
    echo "Currency in DB: " . ($user['currency'] ?? 'NOT SET') . "\n";
    echo "Country in DB: " . ($user['country'] ?? 'NOT SET') . "\n";
    echo "</pre>";
}

$testPrice = 100; 
$userCurrency = $_SESSION['currency'] ?? 'EUR';

echo "<h2>Currency Conversion Test</h2>";
echo "<pre>";
echo "Test price: 100 EUR\n";
echo "Your currency: $userCurrency\n";
echo "Converted price: " . convertPrice($testPrice, 'EUR', $userCurrency) . " " . getCurrencySymbol($userCurrency) . "\n";
echo "</pre>";

echo "<h2>Available Currencies</h2>";
echo "<table border='1' style='border-collapse: collapse;'>";
echo "<tr><th>Country</th><th>Currency</th><th>Symbol</th><th>100 EUR =</th></tr>";

$countries = getCountriesWithCurrencies();
foreach ($countries as $country) {
    $converted = convertPrice(100, 'EUR', $country['currency']);
    echo "<tr>";
    echo "<td>" . $country['flag'] . " " . $country['name'] . "</td>";
    echo "<td>" . $country['currency'] . "</td>";
    echo "<td>" . $country['symbol'] . "</td>";
    echo "<td>" . number_format($converted, 2) . " " . $country['symbol'] . "</td>";
    echo "</tr>";
}
echo "</table>";
?>

<style>
    body {
        font-family: Arial, sans-serif;
        margin: 20px;
        background-color: #f5f5f5;
    }
    h2 {
        color: #333;
        border-bottom: 2px solid #4CAF50;
        padding-bottom: 10px;
    }
    pre {
        background-color: white;
        padding: 15px;
        border-radius: 5px;
        border: 1px solid #ddd;
    }
    table {
        background-color: white;
        width: 100%;
        margin-top: 10px;
    }
    th {
        background-color: #4CAF50;
        color: white;
        padding: 10px;
    }
    td {
        padding: 8px;
    }
    tr:nth-child(even) {
        background-color: #f9f9f9;
    }
</style>
