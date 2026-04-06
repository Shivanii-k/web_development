<?php include_once('header.php'); ?>
<?php include_once('db.php'); ?>

<section class="categories">
  <h2>Grains & Flour</h2>
  <p style="margin-bottom:30px;color:#555;">
    Quality grains & fresh flour for everyday meals 🌾
  </p>

  <div class="category-box">

<?php
// 🔥 CATEGORY ID = 1
$query = "SELECT * FROM products WHERE category_id = 1";
$result = mysqli_query($conn, $query);

if(!$result){
  die("Query Failed: " . mysqli_error($conn));
}

while($row = mysqli_fetch_assoc($result)){

  $id = $row['id'];
  $name = $row['product_name'];
  $price = $row['price'];
  $img = "image/" . $row['product_image'];
  $unit = "kg"; // change if needed
  $stock = $row['stock'];
?>

    <div class="category-card">

      <div class="img-box">
        <img src="<?php echo $img; ?>">

        <i class="fa-regular fa-heart wishlist-icon"
          onclick="toggleWishlist(this,'<?php echo addslashes($name); ?>',<?php echo $price; ?>,'<?php echo $img; ?>')">
        </i>
      </div>

      <h3><?php echo $name; ?></h3>

      <p>₹<?php echo $price; ?> / <?php echo $unit; ?></p>

      <!-- ✅ STOCK -->
      <p style="color:green;font-size:13px;">
        In Stock: <?php echo $stock; ?>
      </p>

      <label style="font-size:13px;color:#555;">
        Quantity (<?php echo $unit; ?>)
      </label>

      <input type="number" class="qty-select"
        value="1" min="1" max="<?php echo $stock; ?>"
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

// BACK
function goBack() {
  window.history.back();
}

// ✅ ADD TO CART + STOCK UPDATE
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

  // 🔥 STOCK UPDATE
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

    alert(name + " (" + qty + " " + unit + ") added to cart 🛒");

    location.reload();
  });
}

// SEARCH
function searchProduct() {
  let input = document.getElementById("searchInput").value.toLowerCase();
  let cards = document.querySelectorAll(".category-card");
  let found = false;

  cards.forEach(card => {
    let name = card.querySelector("h3").innerText.toLowerCase();
    if (name.includes(input)) {
      card.style.display = "block";
      found = true;
    } else {
      card.style.display = "none";
    }
  });

  document.getElementById("notFoundMsg").style.display = found ? "none" : "block";
}

// RESET
function resetProducts() {
  document.querySelectorAll(".category-card").forEach(card => card.style.display = "block");
  document.getElementById("searchInput").value = "";
  document.getElementById("notFoundMsg").style.display = "none";
}

// ❤️ WISHLIST
function toggleWishlist(icon, name, price, img) {
  let wishlist = JSON.parse(localStorage.getItem("wishlist")) || [];
  let existing = wishlist.find(item => item.name === name);

  if (existing) {
    wishlist = wishlist.filter(item => item.name !== name);
    icon.classList.remove("fa-solid","active");
    icon.classList.add("fa-regular");
  } else {
    wishlist.push({ name, price, img });
    icon.classList.remove("fa-regular");
    icon.classList.add("fa-solid","active");
  }

  localStorage.setItem("wishlist", JSON.stringify(wishlist));
  updateWishlistCount();
}

// COUNT
function updateWishlistCount(){
  let wishlist = JSON.parse(localStorage.getItem("wishlist")) || [];
  if(document.getElementById("wishlistCount")){
    document.getElementById("wishlistCount").innerText = wishlist.length;
  }
}

// AUTO HEART
document.querySelectorAll(".wishlist-icon").forEach(icon=>{
  let name = icon.getAttribute("onclick").split("'")[1];
  let wishlist = JSON.parse(localStorage.getItem("wishlist")) || [];

  if(wishlist.some(item=>item.name===name)){
    icon.classList.remove("fa-regular");
    icon.classList.add("fa-solid","active");
  }
});

updateWishlistCount();

</script>

<?php include_once('footer.php'); ?>