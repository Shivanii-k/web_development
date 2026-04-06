<?php include_once('header.php'); ?>
<?php include_once('db.php'); ?>

<section class="categories">
  <h2>Aashirvaad Products</h2>
  <p style="margin-bottom:30px;color:#555;">
    Trusted quality from Aashirvaad
  </p>

  <div class="category-box">

<?php
$query = "SELECT * FROM products WHERE brand_id = 1";
$result = mysqli_query($conn, $query);

if(!$result){
  die("Query Failed: " . mysqli_error($conn));
}

while($row = mysqli_fetch_assoc($result)){

    $id = $row['id'];
    $name = $row['product_name'];
    $price = $row['price'];
    $img = "image/" . $row['product_image'];
    $mrp = $price + 50;
    $unit = "kg/pack";
    $stock = $row['stock'];

    echo '
    <div class="category-card">
      <div class="img-box">
        <img src="'.$img.'">
        <i class="fa-regular fa-heart wishlist-icon"
           onclick="toggleWishlist(this,\''.addslashes($name).'\','.$price.',\''.$img.'\')"></i>
      </div>

      <h3>'.$name.'</h3>

      <p><strike>₹'.$mrp.'</strike> <b>₹'.$price.' / '.$unit.'</b></p>

      <p style="color:green;font-size:13px;">
        In Stock: '.$stock.'
      </p>

      <label style="font-size:13px;color:#555;">Quantity ('.$unit.')</label>
      <input type="number" class="qty-select" value="1" min="1" max="'.$stock.'" style="margin-bottom:10px;">';

      if($stock > 0){
        echo '
        <button class="shop-btn"
          onclick="addToCart(this,'.$id.',\''.addslashes($name).'\','.$price.',\''.$img.'\',\''.$unit.'\','.$stock.')">
          Add to Cart
        </button>';
      } else {
        echo '
        <button class="shop-btn" disabled style="background:gray;">
          Out of Stock
        </button>';
      }

    echo '</div>';
}
?>

  </div>

  <center>
    <button onclick="goBack()" class='back_btn'>Back</button>
  </center>
</section>

<script>
function goBack() {
  window.history.back();
}

function addToCart(btn, id, name, price, img, unit, stock){
  let card = btn.closest(".category-card");
  let qty = parseInt(card.querySelector(".qty-select").value);

  if(qty <= 0){
    alert("Enter valid quantity");
    return;
  }

  if(qty > stock){
    alert("Only " + stock + " items available!");
    return;
  }

  // ✅ AJAX stock update
  fetch("update_stock.php", {
    method: "POST",
    headers: {
      "Content-Type": "application/x-www-form-urlencoded"
    },
    body: "id=" + id + "&qty=" + qty
  })
  .then(res => res.text())
  .then(data => {

    let cart = JSON.parse(localStorage.getItem("cart")) || [];

    cart.push({ id, name, price, img, qty, unit });

    localStorage.setItem("cart", JSON.stringify(cart));

    alert(name + " (" + qty + ") added to cart 🛒");

    location.reload(); // 🔥 reload to update stock
  });
}
</script>

<?php include_once('footer.php'); ?>