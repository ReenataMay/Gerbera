<?php
require_once 'config.php';
requireLogin();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Metode tidak diizinkan']);
    exit();
}

$user_id = getUserId();
$flower_name = $conn->real_escape_string($_POST['flower_name']);
$action = $_POST['action'];

if ($action === 'add') {
    // Check if already favorited
    $check_sql = "SELECT id FROM favorites WHERE user_id = ? AND flower_name = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("is", $user_id, $flower_name);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();
    
    if ($check_result->num_rows > 0) {
        echo json_encode(['success' => false, 'message' => 'Sudah ada di favorit']);
        exit();
    }
    
    // Add to favorites
    $sql = "INSERT INTO favorites (user_id, flower_name) VALUES (?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("is", $user_id, $flower_name);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal menambahkan favorit']);
    }
    
} elseif ($action === 'remove') {
    // Remove from favorites
    $sql = "DELETE FROM favorites WHERE user_id = ? AND flower_name = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("is", $user_id, $flower_name);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal menghapus favorit']);
    }
}
?>