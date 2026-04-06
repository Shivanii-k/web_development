// Load cart from localStorage or start empty
let cart = JSON.parse(localStorage.getItem("cart")) || [];

// Add item to cart
function addToCart(name, price, image) {
  let item = cart.find(p => p.name === name);
  if (item) {
    item.qty++;
  } else {
    cart.push({ name, price, qty: 1, image });
  }
  localStorage.setItem("cart", JSON.stringify(cart));
  alert(`${name} added to cart!`);
  loadCart();
}

// Load cart items into table
function loadCart() {
  let tbody = document.getElementById("cart-items");
  if (!tbody) return;

  tbody.innerHTML = "";
  let total = 0;

  cart.forEach((item, index) => {
    let itemTotal = item.price * item.qty;
    total += itemTotal;

    tbody.innerHTML += `
      <tr>
        <td style="display:flex; align-items:center; gap:10px;">
          <img src="${item.image}" alt="${item.name}" style="width:60px; border-radius:5px;">
          <span>${item.name}</span>
        </td>
        <td>₹${item.price}</td>
        <td>
          <input type="number" value="${item.qty}" min="1" onchange="updateQty(${index}, this.value)">
        </td>
        <td>₹${itemTotal}</td>
        <td>
          <button onclick="removeItem(${index})">Remove</button>
        </td>
      </tr>
    `;
  });

  document.getElementById("grand-total").innerText = "Grand Total: ₹" + total;
}

// Update quantity of item
function updateQty(index, qty) {
  cart[index].qty = parseInt(qty);
  localStorage.setItem("cart", JSON.stringify(cart));
  loadCart();
}

// Remove item from cart
function removeItem(index) {
  cart.splice(index, 1);
  localStorage.setItem("cart", JSON.stringify(cart));
  loadCart();
}

// Checkout simulation
function checkout() {
  if (cart.length === 0) {
    alert("Your cart is empty!");
    return;
  }
  let total = cart.reduce((sum, item) => sum + item.price * item.qty, 0);
  alert(`Thank you for your purchase!\nGrand Total: ₹${total}\nPayment integration next step.`);
  cart = [];
  localStorage.setItem("cart", JSON.stringify(cart));
  loadCart();
}

// Load cart on page load
window.onload = loadCart;
