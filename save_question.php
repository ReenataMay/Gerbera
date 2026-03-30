<?php
require_once 'config.php';
requireLogin();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Metode tidak diizinkan']);
    exit();
}

$user_id = getUserId();
$name = $conn->real_escape_string($_POST['name']);
$email = $conn->real_escape_string($_POST['email']);
$flower_type = $conn->real_escape_string($_POST['flower-type']);
$question = $conn->real_escape_string($_POST['question']);

// Insert question to database
$sql = "INSERT INTO questions (user_id, name, email, flower_type, question) 
        VALUES (?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("issss", $user_id, $name, $email, $flower_type, $question);

if ($stmt->execute()) {
    $flower_names = [
        'lily-of-the-valley' => 'Lily of the Valley',
        'gerbera' => 'Gerbera',
        'lilies' => 'Lilies',
        'lainnya' => 'bunga lainnya'
    ];
    
    $flower_name = $flower_names[$flower_type] ?? 'bunga';
    
    echo json_encode([
        'success' => true,
        'name' => $name,
        'flower' => $flower_name
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Gagal menyimpan pertanyaan']);
}
?>