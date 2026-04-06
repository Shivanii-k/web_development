<?php
include("config/db.php");
include_once('header.php');
?>

<section class="categories">
    <h2>Search Products</h2>

   

    <div class="category-box" id="searchResults">

<?php
$search = "";

if(isset($_GET['query'])){
    $search = trim($_GET['query']);

    // Escape string for SQL
    $search_sql = mysqli_real_escape_string($conn, $search);

    // Query DB
    $result = mysqli_query($conn,"SELECT * FROM products WHERE product_name LIKE '%$search_sql%'");

    if($result && mysqli_num_rows($result) > 0){

        while($row = mysqli_fetch_assoc($result)){
            $id = $row['id'];
            $name = $row['product_name'];
            $price = $row['price'];
            $img = $row['product_image'];
?>

        <div class="category-card">
            <img src="image/<?php echo $img; ?>" alt="<?php echo $name; ?>" style="width:200px;height:200px;">
            <h3><?php echo $name; ?></h3>
            <p>₹<?php echo $price; ?></p>
            <button class="shop-btn" onclick="addToCartJS('<?php echo addslashes($name); ?>',<?php echo $price; ?>,'image/<?php echo $img; ?>')">
                Add to Cart
            </button>
        </div>

<?php
        }

    } else {
        echo "<p style='color:red;'>No products found for \"$search\"</p>";
    }
}
?>

    </div>
</section>

<script>
// Add product to cart (localStorage) compatible with your cart.php
function addToCartJS(name, price, img){
    let cart = JSON.parse(localStorage.getItem("cart")) || [];

    // Check if product already exists
    let exist = cart.find(p => p.name === name);
    if(exist){
        exist.qty += 1;
    } else {
        cart.push({name:name, price:price, img:img, qty:1});
    }

    localStorage.setItem("cart", JSON.stringify(cart));
    alert(name + " added to cart!");
}
</script>

<?php include_once('footer.php'); ?>
