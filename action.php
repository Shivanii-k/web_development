<?php
session_start();

if(!isset($_SESSION['cart'])){
    $_SESSION['cart'] = [];
}

// Add item to cart
if(isset($_POST['pcode'])){
    $pcode = $_POST['pcode'];
    $pname = $_POST['pname'];
    $pprice = $_POST['pprice'];
    $pimage = $_POST['pimage'];

    $found = false;
    foreach($_SESSION['cart'] as &$item){
        if($item['code'] == $pcode){
            $item['qty']++;
            $found = true;
            break;
        }
    }
    if(!$found){
        $_SESSION['cart'][] = [
            'code'=>$pcode,
            'name'=>$pname,
            'price'=>$pprice,
            'img'=>$pimage,
            'qty'=>1
        ];
    }
    echo "<div class='alert alert-success'>$pname added to cart 🛒</div>";
}

// Return cart item count
if(isset($_GET['cartItem'])){
    echo count($_SESSION['cart']);
}
?>