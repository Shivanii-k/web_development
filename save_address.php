<?php
session_start();
header('Content-Type: application/json');
include("config/db.php");

if(!isset($_SESSION['user_id'])) {
    echo json_encode(["status"=>"error","message"=>"Login required"]);
    exit;
}

$user_id = intval($_SESSION['user_id']);
$flat_no = trim($_POST['flat_no'] ?? '');
$address = trim($_POST['address'] ?? '');
$city = trim($_POST['city'] ?? '');
$state = trim($_POST['state'] ?? '');
$pincode = trim($_POST['pincode'] ?? '');
$locality = trim($_POST['locality'] ?? '');
$address_id = intval($_POST['address_id'] ?? 0);

if(empty($address) || empty($city) || empty($pincode)) {
    echo json_encode(["status"=>"error","message"=>"Address details required"]);
    exit;
}

$conn->begin_transaction();

try {
    if($address_id > 0) {
        // Update existing
        $stmt = $conn->prepare("UPDATE user_addresses SET flat_no=?, address=?, city=?, state=?, pincode=?, locality=? WHERE id=? AND user_id=?");
        $stmt->bind_param("ssssssii", $flat_no, $address, $city, $state, $pincode, $locality, $address_id, $user_id);
    } else {
        // Insert new (set as default)
        $stmt = $conn->prepare("INSERT INTO user_addresses (user_id, flat_no, address, city, state, pincode, locality, is_default, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, 1, NOW())");
        $stmt->bind_param("issssssi", $user_id, $flat_no, $address, $city, $state, $pincode, $locality);
        
        // Reset other defaults
        $conn->query("UPDATE user_addresses SET is_default=0 WHERE user_id=$user_id");
    }
    
    $stmt->execute();
    $conn->commit();
    
    echo json_encode(["status"=>"success","message"=>"Address saved"]);
    
} catch(Exception $e) {
    $conn->rollback();
    echo json_encode(["status"=>"error","message"=>"Failed to save"]);
}
?>