<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: auth.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Found Item Submission</title>
  <link rel="stylesheet" href="found1.css" />
</head>
<body>
  <div class="form-container">
    <h2>Found Something? Let Us Know!</h2>

    <label for="userType">I am a <span>*</span></label>
    <select id="userType" required>
      <option value="">Select</option>
      <option value="student">Student</option>
      <option value="teacher">Teacher</option>
    </select>

    <form id="foundForm" enctype="multipart/form-data">
      <label for="finderName">Your Name <span>*</span></label>
      <input type="text" id="finderName" name="finderName" required />

      <div class="form-group">
        <label for="regNo" id="regNoLabel">Reg No <span>*</span></label>
        <input type="text" id="regNo" name="regNo" required />
      </div>

      <label for="itemName">Item Name <span>*</span></label>
      <input type="text" id="itemName" name="itemName" required />

      <label for="location">Found Location <span>*</span></label>
      <input type="text" id="location" name="location" required />

      <label for="dateFound">Date Found <span>*</span></label>
      <input type="date" id="dateFound" name="dateFound" required />

      <label for="description">Description <span>*</span></label>
      <textarea id="description" name="description" rows="4" required></textarea>

      <label for="image">Upload Image</label>
      <input type="file" id="image" name="image" accept="image/*" />

      <label for="email">Email <span>*</span></label>
      <input type="email" id="email" name="email" required />

      <label for="phone">Phone <span>*</span></label>
      <input type="tel" id="phone" name="phone" required />

      <button type="submit">Submit</button>
    </form>
    <div id="msg"></div>
  </div>

  <script src="found.js"></script>
</body>
</html>
