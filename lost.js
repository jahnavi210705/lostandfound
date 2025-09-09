// Handle role change to update Reg No label
const roleSelect = document.getElementById("roleSelect");
const regNoLabel = document.getElementById("regNoLabel");

roleSelect.addEventListener("change", function() {
  const role = this.value;
  if (role === "Teacher") {
    regNoLabel.textContent = "Teacher ID *";
  } else if (role === "Student") {
    regNoLabel.textContent = "Student Reg No *";
  } else {
    regNoLabel.textContent = "Reg No *";
  }
});

// Form submission handler
document.getElementById("lostForm").addEventListener("submit", function (e) 
 {
  e.preventDefault();

  const personName = document.getElementById("personName").value.trim();
  const regNo = document.getElementById("regNo").value.trim();
  const itemName = document.getElementById("itemName").value.trim();
  const location = document.getElementById("location").value.trim();
  const dateLost = document.getElementById("dateLost").value.trim();
  const description = document.getElementById("description").value.trim();
  const contactInfo = document.getElementById("contactInfo").value.trim();
  const successMsg = document.getElementById("successMsg");

  const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  const phonePattern = /^\+?\d{10,15}$/;

  successMsg.style.display = "none";

  if (!personName) { alert("Please enter your Name."); return; }
  if (!regNo) { alert("Please enter your Registration Number / Teacher ID."); return; }
  if (!itemName) { alert("Please enter the Item Name."); return; }
  if (!location) { alert("Please enter the Last Seen Location."); return; }
  if (!dateLost) { alert("Please select the Date Lost."); return; }
  if (!description) { alert("Please provide a Description."); return; }
  if (!contactInfo) { alert("Please provide Contact Info."); return; }

  if (!emailPattern.test(contactInfo) && !phonePattern.test(contactInfo)) {
    alert("Please enter a valid Email address or Phone number.");
    return;
  }

  successMsg.style.display = "block";
  this.reset();
  regNoLabel.textContent = "Reg No *"; // reset label on clear
});
