<?php
session_start();
if (!isset($_SESSION['admin'])) {
  die("Unauthorized access");
}

$conn = new mysqli("localhost", "root", "", "lostandfound");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);
?>
<!DOCTYPE html>
<html>
<head>
  <title>Admin Dashboard - Lost & Found</title>
  <link rel="stylesheet" href="admin.css"> 
</head>
<body>
  <h1>Welcome Admin</h1>

  <?php if(isset($_SESSION['match_status'])): ?>
    <p style="color: green;"><?php echo $_SESSION['match_status']; unset($_SESSION['match_status']); ?></p>
  <?php endif; ?>

  <h2>Lost Items</h2>
  <table border="1">
    <tr>
      <th>ID</th><th>Name</th><th>Role</th><th>Item</th><th>Category</th><th>Location</th><th>Date</th><th>Action</th>
    </tr>
    <?php
    $lost_items = $conn->query("SELECT * FROM lost_items ORDER BY id DESC");
    while ($row = $lost_items->fetch_assoc()) {
      $category = $row['category'] ?? 'N/A';
      $lost_date = $row['lost_date'] ?? $row['date_lost'] ?? 'N/A';
      echo "<tr>
        <td>{$row['id']}</td>
        <td>{$row['name']}</td>
        <td>{$row['role']}</td>
        <td>{$row['item_name']}</td>
        <td>$category</td>
        <td>{$row['location']}</td>
        <td>$lost_date</td>
        <td>
          <a href='admin_action.php?action=match&type=lost&id={$row['id']}'>Send Match Alert</a> | 
          <a href='admin_action.php?action=delete&type=lost&id={$row['id']}' onclick='return confirm(\"Are you sure?\")'>Delete</a>
        </td>
      </tr>";
    }
    ?>
  </table>

  <h2>Found Items</h2>
  <table border="1">
    <tr>
      <th>ID</th><th>Name</th><th>Role</th><th>Item</th><th>Location</th><th>Date Found</th><th>Action</th>
    </tr>
    <?php
    $found_items = $conn->query("SELECT * FROM found_items ORDER BY id DESC");
    while ($row = $found_items->fetch_assoc()) {
      $date_found = $row['date_found'] ?? 'N/A';
      echo "<tr>
        <td>{$row['id']}</td>
        <td>{$row['name']}</td>
        <td>{$row['role']}</td>
        <td>{$row['item_name']}</td>
        <td>{$row['location']}</td>
        <td>$date_found</td>
        <td>
          <a href='admin_action.php?action=delete&type=found&id={$row['id']}' onclick='return confirm(\"Are you sure?\")'>Delete</a>
        </td>
      </tr>";
    }
    ?>
  </table>
</body>
</html>
