<?php include_once('header.php'); ?>
<?php include_once('db.php'); ?>

<section class="categories">
  <h2>Juice & Cold Drinks</h2>
  <p style="margin-bottom:30px;color:#555;">
    Refreshing juices & chilled drinks for every season 🧃
  </p>

  <div class="category-box">

<?php
// 🔥 CATEGORY ID = 8
$query = "SELECT * FROM products WHERE category_id = 8 ORDER BY product_name";
$result = mysqli_query($conn, $query);

if(!$result){
  die("Query Failed: " . mysqli_error($conn));
}

while($row = mysqli_fetch_assoc($result)){
  $id = $row['id'];
  $name = $row['product_name'];
  $price = $row['price'];
  $img = "image/" . $row['product_image'];
  $stock = $row['stock'];
  
  // 🔥 UNIT & MRP FOR DRINKS
  $mrp = $price + 15;
  $unit = "L"; 
?>

    <div class="category-card">
      <div class="img-box">
        <img src="<?php echo $img; ?>" alt="<?php echo $name; ?>">

        <i class="fa-regular fa-heart wishlist-icon"
          onclick="toggleWishlist(this,'<?php echo addslashes($name); ?>',<?php echo $price; ?>,'<?php echo $img; ?>')">
        </i>
      </div>

      <h3><?php echo $name; ?></h3>

      <!-- 🔥 MRP + DISCOUNT -->
      <p>
        <strike>₹<?php echo $mrp; ?></strike>
        <b>₹<?php echo $price; ?> / <?php echo $unit; ?></b>
      </p>

      <!-- 🔥 STOCK -->
      <p style="color:green;font-size:13px;">
        In Stock: <?php echo $stock; ?>
      </p>

      <label style="font-size:13px;color:#555;">
        Quantity (<?php echo $unit; ?>)
      </label>

      <input type="number" class="qty-select"
        value="1" min="0.5" max="<?php echo $stock; ?>" step="0.5"
        style="margin-bottom:10px;">

      <?php if($stock > 0){ ?>
        <button class="shop-btn"
          onclick="addToCart(this,<?php echo $id; ?>,'<?php echo addslashes($name); ?>',<?php echo $price; ?>,'<?php echo $img; ?>','<?php echo $unit; ?>',<?php echo $stock; ?>)">
          Add to Cart
        </button>
      <?php } else { ?>
        <button class="shop-btn" disabled style="background:gray;">
          Out of Stock
        </button>
      <?php } ?>
    </div>

<?php } ?>

  </div>

  <center>
    <button onclick="goBack()" class='back_btn'>Back</button>
  </center>
</section>

<script>
// 🔥 BACK BUTTON
function goBack() {
  window.history.back();
}

// 🔥 ADD TO CART + STOCK UPDATE (WORKS EVERYWHERE)
function addToCart(btn, id, name, price, img, unit, stock){
  let card = btn.closest(".category-card");
  let qty = parseFloat(card.querySelector(".qty-select").value);

  if(qty <= 0){
    alert("Enter valid quantity");
    return;
  }

  if(qty > stock){
    alert("Only " + stock + " " + unit + " available!");
    return;
  }

  // 🔥 UPDATE STOCK VIA AJAX
  fetch("update_stock.php", {
    method: "POST",
    headers: {"Content-Type": "application/x-www-form-urlencoded"},
    body: "id=" + id + "&qty=" + qty
  })
  .then(res => res.text())
  .then(data => {
    // 🔥 ADD TO LOCALSTORAGE CART
    let cart = JSON.parse(localStorage.getItem("cart")) || [];
    cart.push({id, name, price, img, qty, unit});
    localStorage.setItem("cart", JSON.stringify(cart));

    alert(name + " (" + qty + " " + unit + ") added to cart 🛒");
    location.reload();
  })
  .catch(err => {
    alert("Added to cart (stock sync failed)");
    let cart = JSON.parse(localStorage.getItem("cart")) || [];
    cart.push({id, name, price, img, qty, unit});
    localStorage.setItem("cart", JSON.stringify(cart));
  });
}

// 🔥 WISHLIST (PERFECT)
function toggleWishlist(icon, name, price, img){
  let wishlist = JSON.parse(localStorage.getItem("wishlist")) || [];
  let index = wishlist.findIndex(item => item.name === name);

  if(index > -1){
    wishlist.splice(index, 1);
    icon.classList.remove("fa-solid", "active");
    icon.classList.add("fa-regular");
  } else {
    wishlist.push({name, price, img});
    icon.classList.remove("fa-regular");
    icon.classList.add("fa-solid", "active");
  }

  localStorage.setItem("wishlist", JSON.stringify(wishlist));
  updateWishlistCount();
}

// 🔥 WISHLIST COUNT
function updateWishlistCount(){
  let wishlist = JSON.parse(localStorage.getItem("wishlist")) || [];
  let countEl = document.getElementById("wishlistCount");
  if(countEl) countEl.innerText = wishlist.length;
}

// 🔥 AUTO HEART CHECK
document.addEventListener("DOMContentLoaded", function(){
  document.querySelectorAll(".wishlist-icon").forEach(icon => {
    let onclickStr = icon.getAttribute("onclick");
    let name = onclickStr.split("'")[1];
    let wishlist = JSON.parse(localStorage.getItem("wishlist")) || [];
    
    if(wishlist.some(item => item.name === name)){
      icon.classList.remove("fa-regular");
      icon.classList.add("fa-solid", "active");
    }
  });
  updateWishlistCount();
});

</script>

<?php include_once('footer.php'); ?>