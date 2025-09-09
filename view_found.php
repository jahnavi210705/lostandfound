<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "lostandfound";

// Create connection
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch found items
$sql = "SELECT * FROM found_items ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Found Items Table</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #f2f6fa;
      padding: 20px;
    }

    h2 {
      text-align: center;
      color: #2c3e50;
      margin-bottom: 30px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      background-color: #fff;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    }

    th, td {
      padding: 12px 15px;
      border: 1px solid #ddd;
      text-align: left;
    }

    th {
      background-color: #e8eaf6;
      color: #2c3e50;
    }

    tr:nth-child(even) {
      background-color: #f5f5f5;
    }

    img {
      width: 100px;
      height: auto;
      border-radius: 4px;
    }

    .no-items {
      text-align: center;
      color: #888;
      font-size: 18px;
      margin-top: 40px;
    }
  </style>
</head>
<body>

<h2>📋 Reported Found Items</h2>

<?php if ($result && $result->num_rows > 0): ?>
  <table>
    <tr>
      <th>ID</th>
      <th>Name</th>
      <th>Role</th>
      <th>Reg No</th>
      <th>Item Name</th>
      <th>Date Found</th>
      <th>Location</th>
      <th>Description</th>
      <th>Contact</th>
      <th>Image</th>
    </tr>

    <?php while ($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?= htmlspecialchars($row['id']) ?></td>
        <td><?= htmlspecialchars($row['name']) ?></td>
        <td><?= htmlspecialchars($row['role']) ?></td>
        <td><?= htmlspecialchars($row['reg_no']) ?></td>
        <td><?= htmlspecialchars($row['item_name']) ?></td>
        <td><?= htmlspecialchars($row['date_found']) ?></td>
        <td><?= htmlspecialchars($row['location']) ?></td>
        <td><?= htmlspecialchars($row['description']) ?></td>
        <td>
          <?= htmlspecialchars($row['email']) ?><br>
          <?= htmlspecialchars($row['phone']) ?>
        </td>
        <td>
          <?php if (!empty($row['image_path']) && file_exists($row['image_path'])): ?>
            <img src="<?= htmlspecialchars($row['image_path']) ?>" alt="Item Image">
          <?php else: ?>
            No Image
          <?php endif; ?>
        </td>
      </tr>
    <?php endwhile; ?>
  </table>
<?php else: ?>
  <p class="no-items">No found items reported yet.</p>
<?php endif; ?>

</body>
</html>
