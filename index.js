// Check if user is logged in; if not, open auth modal
function checkLogin(redirectTo) {
  fetch('check_session.php')
    .then(res => res.text())
    .then(data => {
      if (data.trim() === "logged_in") {
        window.location.href = redirectTo;
      } else {
        showAuthModal(redirectTo);
      }
    })
    .catch(err => {
      console.error("Error checking login session:", err);
      alert("Something went wrong. Please try again later.");
    });
}

// Load auth.html into modal and show it
function showAuthModal(redirectTo) {
  fetch('auth.html')
    .then(response => response.text())
    .then(html => {
      const modal = document.getElementById("authModal");
      const content = document.getElementById("authContent");

      if (modal && content) {
        content.innerHTML = html;
        modal.classList.remove("hidden");

        // Inject hidden redirect field
        const form = content.querySelector("form");
        if (form) {
          const input = document.createElement("input");
          input.type = "hidden";
          input.name = "redirect_to";
          input.value = redirectTo;
          form.appendChild(input);
        }

        // Close button (if defined in auth.html)
        const closeBtn = content.querySelector(".close-btn");
        if (closeBtn) {
          closeBtn.addEventListener("click", () => {
            modal.classList.add("hidden");
          });
        }
      } else {
        console.warn("Modal structure not found in DOM.");
      }
    })
    .catch(err => {
      console.error("Error loading auth.html:", err);
      alert("Unable to load authentication form.");
    });
}
