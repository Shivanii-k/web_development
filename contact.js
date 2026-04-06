// Contact form validation and submission
const form = document.getElementById("contactForm");
const msg = document.getElementById("form-msg");

form.addEventListener("submit", function(e) {
  e.preventDefault();

  // Get values
  const name = document.getElementById("name").value.trim();
  const email = document.getElementById("email").value.trim();
  const subject = document.getElementById("subject").value.trim();
  const message = document.getElementById("message").value.trim();

  // Simple validation
  if (!name || !email || !subject || !message) {
    alert("Please fill in all fields!");
    return;
  }

  // Email validation
  const emailPattern = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;
  if (!email.match(emailPattern)) {
    alert("Please enter a valid email address!");
    return;
  }

  // Success simulation
  msg.style.display = "block";
  msg.innerText = "Thank you! Your message has been sent.";
  form.reset();
});
