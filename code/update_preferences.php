<?php
include('connect.php');
session_start();

header('Content-Type: application/json');

if (!isset($_SESSION['user_id']) && !isset($_SESSION['admin_id'])) {
    echo json_encode(['success' => false, 'error' => 'Not logged in']);
    exit();
}

$data = json_decode(file_get_contents('php://input'), true);
$key = $data['key'] ?? '';
$value = $data['value'] ?? '';

if (empty($key)) {
    echo json_encode(['success' => false, 'error' => 'Invalid key']);
    exit();
}

try {
    $user_id = $_SESSION['user_id'] ?? $_SESSION['admin_id'] ?? null;
    
    $allowed_keys = ['dark_mode', 'language', 'currency', 'country'];
    if (!in_array($key, $allowed_keys)) {
        echo json_encode(['success' => false, 'error' => 'Invalid key']);
        exit();
    }
    
    $stmt = $pdo->prepare("UPDATE user SET $key = ? WHERE IDU = ?");
    $stmt->execute([$value, $user_id]);
    
    $_SESSION[$key] = $value;
    
    echo json_encode(['success' => true]);
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>
