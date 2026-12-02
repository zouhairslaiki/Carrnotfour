<?php
$host = 'localhost'; 
$dbname = 'test'; 
$username = 'root'; 
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("<div style='color: red; font-size: 18px; padding: 20px;'>Erreur de connexion : " . $e->getMessage() . "</div>");
}
?>

