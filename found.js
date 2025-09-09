document.getElementById("foundForm").addEventListener("submit", function(e) {
  const email = document.getElementById("email").value.trim();
  const phone = document.getElementById("phone").value.trim();
  const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  const phoneRegex = /^[6-9]\d{9}$/;

  if (!emailRegex.test(email)) {
    alert("❌ Please enter a valid email address.");
    e.preventDefault();
    return;
  }

  if (!phoneRegex.test(phone)) {
    alert("❌ Please enter a valid 10-digit phone number starting with 6-9.");
    e.preventDefault();
    return;
  }

  // optional: show loading message or animation here
});
