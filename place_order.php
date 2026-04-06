<?php
ob_start();
session_start();
header('Content-Type: application/json');

error_reporting(0);

include("config/db.php");

// ✅ LOGIN CHECK
if(!isset($_SESSION['user_id'])){
    echo json_encode(["status"=>"error","message"=>"Please login first"]);
    exit;
}

$user_id = intval($_SESSION['user_id']);

// ✅ POST DATA
$name    = trim($_POST['name'] ?? '');
$email   = trim($_POST['email'] ?? '');
$phone   = trim($_POST['phone'] ?? '');
$address = trim($_POST['address'] ?? '');
$payment = trim($_POST['payment'] ?? '');
$cartRaw = $_POST['cart'] ?? '';

// ✅ OPTIONAL LOCATION
$lat = $_POST['lat'] ?? '';
$lon = $_POST['lon'] ?? '';

// ✅ VALIDATION
if(empty($name) || empty($email) || empty($phone) || empty($address) || empty($payment) || empty($cartRaw)){
    echo json_encode(["status"=>"error","message"=>"All fields required"]);
    exit;
}

// ✅ CART DECODE
$cart = json_decode($cartRaw, true);

if(!$cart || !is_array($cart)){
    echo json_encode(["status"=>"error","message"=>"Invalid cart data"]);
    exit;
}

// ✅ CALCULATE TOTAL
$total_amount = 0;
foreach($cart as $item){
    $price = floatval($item['price'] ?? 0);
    $qty   = intval($item['qty'] ?? 1);
    $total_amount += ($price * $qty);
}

$status = "Pending";

// ✅ BUILD LOCATION STRING
$location = $address;

if(!empty($lat) && !empty($lon)){
    $location .= " (Lat: $lat, Lon: $lon)";
}

// ✅ START TRANSACTION
$conn->begin_transaction();

try{

    // ✅ INSERT ORDER
    $stmt = $conn->prepare("
        INSERT INTO orders 
        (user_id, total_amount, payment_method, order_status, created_at,
         customer_name, customer_email, phone, customer_address, location) 
        VALUES (?, ?, ?, ?, NOW(), ?, ?, ?, ?, ?)
    ");

    if(!$stmt){
        throw new Exception("Prepare failed");
    }

    $stmt->bind_param(
        "idsssssss",
        $user_id,
        $total_amount,
        $payment,
        $status,
        $name,
        $email,
        $phone,
        $address,
        $location
    );

    if(!$stmt->execute()){
        throw new Exception("Order insert failed");
    }

    $order_id = $stmt->insert_id;
    $stmt->close();

    // ✅ INSERT ORDER ITEMS
    $stmt_item = $conn->prepare("
        INSERT INTO order_items 
        (order_id, product_id, product_name, product_image, quantity, price) 
        VALUES (?, ?, ?, ?, ?, ?)
    ");

    if(!$stmt_item){
        throw new Exception("Item prepare failed");
    }

    foreach($cart as $item){

        $product_id = intval($item['id'] ?? 0);
        $pname      = trim($item['name'] ?? '');
        $image      = trim($item['img'] ?? '');
        $qty        = intval($item['qty'] ?? 1);
        $price      = floatval($item['price'] ?? 0);

        $stmt_item->bind_param("iissid", $order_id, $product_id, $pname, $image, $qty, $price);

        if(!$stmt_item->execute()){
            throw new Exception("Item insert failed");
        }
    }

    $stmt_item->close();

    // ✅ COMMIT
    $conn->commit();

    echo json_encode([
        "status"=>"success",
        "message"=>"Order placed successfully",
        "order_id"=>$order_id
    ]);

}catch(Exception $e){
    $conn->rollback();
    echo json_encode([
        "status"=>"error",
        "message"=>"Order failed: ".$e->getMessage()
    ]);
}

if(!$stmt){
    throw new Exception("Prepare failed: " . $conn->error);
}

if(!$stmt_item){
    throw new Exception("Item prepare failed: " . $conn->error);
}

ob_end_flush();
exit;
?>