<?php
include('connect.php');

session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$product_id = isset($_GET['idp']) ? $_GET['idp'] : null;

if ($product_id) {
    $stmt = $pdo->prepare("SELECT LIBELLE, PRIX FROM produit WHERE ID = ?");
    $stmt->execute([$product_id]);
    $produit = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($produit) {
        $product_name = $produit['LIBELLE'];
        $product_price = $produit['PRIX'];

        $stmt_check = $pdo->prepare("SELECT * FROM panier WHERE ID = ? AND idp = ?");
        $stmt_check->execute([$user_id, $product_id]);

        if ($stmt_check->fetch()) {
            $stmt_delete = $pdo->prepare("DELETE FROM panier WHERE ID = ? AND idp = ?");
            $stmt_delete->execute([$user_id, $product_id]);
            
            $_SESSION['message'] = "Le produit a été retiré du panier avec succès.";
        } else {
            $stmt_insert = $pdo->prepare("INSERT INTO panier (ID, produit, prix, idp) VALUES (?, ?, ?, ?)");
            $stmt_insert->execute([$user_id, $product_name, $product_price, $product_id]);

            $_SESSION['message'] = "Le produit a été ajouté au panier avec succès.";
        }
    } 
}

$redirect_url = "produit.php";
if (isset($_SERVER['HTTP_REFERER'])) {
    $referer = $_SERVER['HTTP_REFERER'];
    if (strpos($referer, 'panier.php') !== false) {
        $redirect_url = "panier.php";
    } elseif (strpos($referer, 'profil.php') !== false) {
        $redirect_url = "profil.php";
    } elseif (isset($_GET['idc'])) {
        $redirect_url = "produit.php?idc=" . $_GET['idc'];
    }
}

header("Location: " . $redirect_url); 
exit();
?>
