// Toggle between Login and Register forms
console.log("auth.js is loaded!");

document.getElementById("showSignup").addEventListener("click", function (e) {
  e.preventDefault();
  document.getElementById("loginBox").style.display = "none";
  document.getElementById("signupBox").style.display = "block";
});

document.getElementById("showLogin").addEventListener("click", function (e) {
  e.preventDefault();
  document.getElementById("signupBox").style.display = "none";
  document.getElementById("loginBox").style.display = "block";
});

// LOGIN
document.getElementById("loginForm").addEventListener("submit", function (e) {
  e.preventDefault();
  const email = document.querySelector('#loginForm input[name="email"]').value.trim();
  const password = document.querySelector('#loginForm input[name="password"]').value.trim();

  if (email === "" || password === "") {
    alert("Please fill all fields");
    return;
  }

  fetch("auth.php", {
    method: "POST",
    headers: { "Content-Type": "application/x-www-form-urlencoded" },
    body: `action=login&email=${encodeURIComponent(email)}&password=${encodeURIComponent(password)}`
  })
    .then(res => res.text())
    .then(data => {
      if (data.trim() === "success") {
        const urlParams = new URLSearchParams(window.location.search);
        const redirectTo = urlParams.get('redirect_to') || "index.html";
        window.location.href = redirectTo;
      } else {
        alert(data);
      }
    });
});

// SIGNUP
document.getElementById("signupForm").addEventListener("submit", function (e) {
  e.preventDefault();
  const name = document.querySelector('#signupForm input[type="text"]').value.trim();
  const email = document.querySelector('#signupForm input[type="email"]').value.trim();
  const password = document.querySelectorAll('#signupForm input[type="password"]')[0].value.trim();
  const confirmPassword = document.querySelectorAll('#signupForm input[type="password"]')[1].value.trim();

  if (!name || !email || !password || !confirmPassword) {
    alert("Please fill all fields");
    return;
  }

  if (password !== confirmPassword) {
    alert("Passwords do not match");
    return;
  }

  fetch("auth.php", {
    method: "POST",
    headers: { "Content-Type": "application/x-www-form-urlencoded" },
    body: `action=signup&name=${encodeURIComponent(name)}&email=${encodeURIComponent(email)}&password=${encodeURIComponent(password)}`
  })
    .then(res => res.text())
    .then(data => {
      if (data.trim() === "signup_success") {
        alert("Signup successful! Please login.");
        document.getElementById("signupBox").style.display = "none";
        document.getElementById("loginBox").style.display = "block";
      } else {
        alert(data);
      }
    });
});
