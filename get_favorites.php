<?php
require_once 'config.php';
requireLogin();

header('Content-Type: application/json');

$user_id = getUserId();

$sql = "SELECT flower_name FROM favorites WHERE user_id = ? ORDER BY created_at DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$favorites = [];
while ($row = $result->fetch_assoc()) {
    $favorites[] = $row['flower_name'];
}

echo json_encode($favorites);
?>