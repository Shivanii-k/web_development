<?php
session_start();
header('Content-Type: application/json');
include("config/db.php");

if(!isset($_SESSION['user_id'])) {
    echo json_encode(["status"=>"error","message"=>"Login required"]);
    exit;
}

$user_id = intval($_SESSION['user_id']);

$stmt = $conn->prepare("SELECT * FROM user_addresses WHERE user_id = ? ORDER BY is_default DESC, id DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$addresses = [];
while($row = $result->fetch_assoc()) {
    $addresses[] = $row;
}

echo json_encode([
    "status" => "success", 
    "addresses" => $addresses
]);
?>