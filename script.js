// Script for Add-to-Cart + Cart Management
let cart = JSON.parse(localStorage.getItem("cart")) || [];

// Add-to-Cart function
function addToCart(name, price, image) {
  const existing = cart.find(item => item.name === name);
  if (existing) {
    existing.qty += 1;
  } else {
    cart.push({name, price, qty:1, image});
  }
  localStorage.setItem("cart", JSON.stringify(cart));
  alert(`${name} added to cart!`);
  renderCart();
}

// Render Cart Table
function renderCart() {
  const tbody = document.querySelector("#cart-table tbody");
  tbody.innerHTML = "";
  let grandTotal = 0;

  cart.forEach((item, index) => {
    const subtotal = item.price * item.qty;
    grandTotal += subtotal;

    const row = document.createElement("tr");
    row.innerHTML = `
      <td>
        <img src="${item.image}" alt="${item.name}" style="width:60px; border-radius:5px;">
        <span>${item.name}</span>
      </td>
      <td>₹${item.price}</td>
      <td><input type="number" min="1" value="${item.qty}" onchange="updateQty(${index}, this.value)"></td>
      <td>₹${subtotal}</td>
      <td><button onclick="removeItem(${index})">Remove</button></td>
    `;
    tbody.appendChild(row);
  });

  document.getElementById("grand-total").textContent = `Grand Total: ₹${grandTotal}`;
}

// Update Quantity
function updateQty(index, value) {
  cart[index].qty = parseInt(value);
  localStorage.setItem("cart", JSON.stringify(cart));
  renderCart();
}

// Remove Item
function removeItem(index) {
  cart.splice(index,1);
  localStorage.setItem("cart", JSON.stringify(cart));
  renderCart();
}

// Checkout
function checkout() {
  if(cart.length === 0){
    alert("Your cart is empty!");
    return;
  }
  alert("Thank you for your purchase! Total: ₹" + cart.reduce((sum, item)=>sum + item.price*item.qty,0));
  cart = [];
  localStorage.setItem("cart", JSON.stringify(cart));
  renderCart();
}

// Initial render
document.addEventListener("DOMContentLoaded", renderCart);
