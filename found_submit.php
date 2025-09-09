<?php
session_start();

require 'email.php';

$conn = new mysqli("localhost", "root", "", "lostandfound");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Collect POST data safely
$name = $_POST['name'] ?? '';
$role = $_POST['role'] ?? '';
$reg_no = $_POST['reg_no'] ?? '';
$item_name = $_POST['item_name'] ?? '';
$location = $_POST['location'] ?? '';
$date_found = $_POST['date_found'] ?? '';
$description = $_POST['description'] ?? '';
$email = $_POST['email'] ?? '';
$phone = $_POST['phone'] ?? '';

$stmt = $conn->prepare("INSERT INTO found_items (name, role, reg_no, item_name, location, date_found, description, email, phone) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("sssssssss", $name, $role, $reg_no, $item_name, $location, $date_found, $description, $email, $phone);

if ($stmt->execute()) {
    $adminEmailSent = sendFoundSubmissionEmailToAdmin([
        'name' => $name,
        'role' => $role,
        'item_name' => $item_name,
        'location' => $location,
        'date_found' => $date_found,
        'description' => $description,
        'email' => $email,
        'phone' => $phone
    ]);
    $thankYouSent = sendThankYouEmailToFounder($email, $name, $item_name);

    if ($adminEmailSent && $thankYouSent) {
        echo "<script>alert('Found item submitted successfully! Emails sent.'); window.location.href='found.html';</script>";
    } else {
        echo "<script>alert('Found item submitted but failed to send emails.'); window.location.href='found.html';</script>";
    }
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
