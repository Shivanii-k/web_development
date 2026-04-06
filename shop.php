<?php include_once('header.php'); ?>
<?php include("config/db.php"); ?>

<section class="categories">
<h2>All Products</h2>

<div class="category-box">

<?php

$sql = "SELECT * FROM products";
$result = mysqli_query($conn,$sql);

while($row = mysqli_fetch_assoc($result)){

?>

<div class="category-card">

<img src="image/<?php echo $row['product_image']; ?>" alt="product">

<h3><?php echo $row['product_name']; ?></h3>

<p>₹<?php echo $row['price']; ?></p>



<button class="shop-btn"
onclick="addToCart(
'<?php echo $row['product_name']; ?>',
<?php echo $row['price']; ?>,
'image/<?php echo $row['product_image']; ?>'
)">
Add to Cart
</button>

</div>

<?php } ?>

</div>
</section>

<center>
<button onclick="goBack()" class='back_btn'>Back</button>
</center>

<br><br>

<script>

function goBack(){
window.history.back();
}

/* ADD TO CART FUNCTION */

function addToCart(name, price, img){

let cart = JSON.parse(localStorage.getItem("cart")) || [];

let existing = cart.find(item => item.name === name);

if(existing){
existing.qty += 1;
}else{
cart.push({name,price,img,qty:1});
}

localStorage.setItem("cart",JSON.stringify(cart));

alert(name + " added to cart 🛒");

}

</script>

<?php include_once('footer.php'); ?>