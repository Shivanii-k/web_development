// Simulate orders (we will later replace with DB)
let orders = JSON.parse(localStorage.getItem("orders")) || [];

// Save order when checkout happens
function saveOrder() {
  let cart = JSON.parse(localStorage.getItem("cart")) || [];
  if (cart.length === 0) return;

  // Create a simple order ID and date
  let orderId = "ORD" + Math.floor(Math.random() * 100000);
  let orderDate = new Date().toLocaleString();

  cart.forEach(item => {
    orders.push({
      orderId: orderId,
      name: item.name,
      price: item.price,
      qty: item.qty,
      img: item.img,
      date: orderDate
    });
  });

  localStorage.setItem("orders", JSON.stringify(orders));
}

// Load orders on orders.html
function loadOrders() {
  let tbody = document.querySelector("#orders-table tbody");
  if (!tbody) return;

  tbody.innerHTML = "";

  if (orders.length === 0) {
    tbody.innerHTML = `<tr><td colspan="7">No orders yet!</td></tr>`;
    return;
  }

  orders.forEach(item => {
    let total = item.price * item.qty;
    tbody.innerHTML += `
      <tr>
        <td>${item.orderId}</td>
        <td>${item.name}</td>
        <td><img src="${item.img}" alt="${item.name}" style="width:60px; border-radius:5px;"></td>
        <td>₹${item.price}</td>
        <td>${item.qty}</td>
        <td>₹${total}</td>
        <td>${item.date}</td>
      </tr>
    `;
  });
}

// Call saveOrder when user checks out
if (window.location.pathname.includes("checkout.html")) {
  saveOrder();
  localStorage.setItem("cart", JSON.stringify([])); // clear cart
}

// Load orders on page load
window.onload = loadOrders;
