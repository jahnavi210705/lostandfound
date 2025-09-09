<?php
$conn = new mysqli("localhost", "root", "", "lostandfound");

$result = $conn->query("SELECT * FROM lost_items ORDER BY lost_date DESC");
?>

<!DOCTYPE html>
<html>
<head>
  <title>All Lost Items</title>
  <style>
    table { border-collapse: collapse; width: 100%; }
    th, td { padding: 10px; border: 1px solid #ccc; text-align: left; }
    th { background-color: #f2f2f2; }
    img { max-width: 100px; }
  </style>
</head>
<body>
  <h2>Lost Items Reported</h2>
  <table>
    <tr>
      <th>ID</th>
      <th>Name</th>
      <th>Role</th>
      <th>Reg No</th>
      <th>Item</th>
      <th>Category</th>
      <th>Date</th>
      <th>Location</th>
      <th>Description</th>
      <th>Contact</th>
      <th>Image</th>
    </tr>
    <?php while($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?= $row['id'] ?></td>
        <td><?= $row['name'] ?></td>
        <td><?= $row['role'] ?></td>
        <td><?= $row['reg_no'] ?></td>
        <td><?= $row['item_name'] ?></td>
        <td><?= $row['category'] ?></td>
        <td><?= $row['lost_date'] ?></td>
        <td><?= $row['location'] ?></td>
        <td><?= $row['description'] ?></td>
        <td><?= $row['contact_info'] ?></td>
        <td>
          <?php if ($row['image_path']): ?>
            <img src="<?= $row['image_path'] ?>" alt="Lost Item">
          <?php else: ?>
            No Image
          <?php endif; ?>
        </td>
      </tr>
    <?php endwhile; ?>
  </table>
</body>
</html>
