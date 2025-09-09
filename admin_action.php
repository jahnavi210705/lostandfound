<?php
session_start();
if (!isset($_SESSION['admin'])) {
    die("Unauthorized access");
}

require 'email.php';

$conn = new mysqli("localhost", "root", "", "lostandfound");
if ($conn->connect_error) die("DB Connection failed");

$action = $_GET['action'] ?? '';
$type = $_GET['type'] ?? '';
$id = intval($_GET['id'] ?? 0);

if (!$action || !$type || !$id) {
    die("Invalid request");
}

if ($action === 'match' && $type === 'lost') {
    $res = $conn->query("SELECT * FROM lost_items WHERE id = $id");
    if ($res && $res->num_rows > 0) {
        $data = $res->fetch_assoc();

        $success = sendMatchAlertToUser(
            $data['contact_info'] ?? $data['email'], // adapt if you used contact_info or email field
            $data['name'],
            $data['item_name'],
            $data['location'],
            $data['lost_date'] ?? $data['date_lost'] ?? '',
            $data['description'] ?? '',
            $data['category'] ?? 'N/A'
        );

        if ($success) {
            $_SESSION['match_status'] = "✅ Match alert sent to {$data['email']}";
        } else {
            $_SESSION['match_status'] = "❌ Failed to send email";
        }
    }
    header("Location: admin_dashboard.php");
    exit();
}

if ($action === 'delete') {
    if ($type === 'lost') {
        $conn->query("DELETE FROM lost_items WHERE id = $id");
    } elseif ($type === 'found') {
        $conn->query("DELETE FROM found_items WHERE id = $id");
    }
    header("Location: admin_dashboard.php");
    exit();
}

echo "Invalid action";
?>
