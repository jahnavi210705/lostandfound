<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: auth.html"); // redirect to login if not logged in
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Lost and Found | Home</title>
</head>
<body>
  <h1>Welcome, <?php echo $_SESSION['user_name']; ?>!</h1>
  <p>This is your Lost & Found dashboard.</p>
  <a href="logout.php">Logout</a>
</body>
</html>
