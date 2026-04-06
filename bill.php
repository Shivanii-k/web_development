<?php
session_start();
include("config/db.php");

$order_id = intval($_GET['id'] ?? 0);
if($order_id <= 0 || !isset($_SESSION['user_id'])) {
    die("Access denied");
}

$stmt = $conn->prepare("SELECT bill_path FROM orders WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $order_id, $_SESSION['user_id']);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

if($order && file_exists("bills/{$order['bill_path']}")) {
    header('Content-Type: application/pdf');
    header('Content-Disposition: inline; filename="Martigo_Bill_'.$order_id.'.pdf"');
    readfile("bills/{$order['bill_path']}");
} else {
    echo "Bill not ready. Please wait or contact support.";
}
?>