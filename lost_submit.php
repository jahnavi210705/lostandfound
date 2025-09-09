<?php
session_start();

require 'email.php';

$conn = new mysqli("localhost", "root", "", "lostandfound");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Collect POST data safely
$role = $_POST['role'] ?? '';
$name = $_POST['personName'] ?? '';
$reg_no = $_POST['regNo'] ?? '';
$item_name = $_POST['itemName'] ?? '';
$category = $_POST['category'] ?? '';
$location = $_POST['location'] ?? '';
$date_lost = $_POST['dateLost'] ?? '';
$description = $_POST['description'] ?? '';
$contact = $_POST['contactInfo'] ?? '';

// Handle image upload if exists
$image_path = "";
if (isset($_FILES['itemImage']) && $_FILES['itemImage']['error'] == 0) {
    $upload_dir = "uploads/";
    if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);
    $image_path = $upload_dir . basename($_FILES["itemImage"]["name"]);
    move_uploaded_file($_FILES["itemImage"]["tmp_name"], $image_path);
}

// Prepare and execute insert statement
$stmt = $conn->prepare("INSERT INTO lost_items (role, name, reg_no, item_name, category, location, lost_date, description, contact_info, image_path) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssssssssss", $role, $name, $reg_no, $item_name, $category, $location, $date_lost, $description, $contact, $image_path);

if ($stmt->execute()) {
    $mailSent = sendLostSubmissionEmail($contact, $name, $item_name, $category, $location, $date_lost, $description);
    if ($mailSent) {
        echo "<script>alert('Lost item submitted successfully and confirmation email sent!'); window.location.href='lost.html';</script>";
    } else {
        echo "<script>alert('Lost item submitted but email sending failed!'); window.location.href='lost.html';</script>";
    }
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
