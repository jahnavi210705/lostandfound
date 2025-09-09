<?php
session_start();

$host = "localhost";
$user = "root";
$pass = "";
$db = "lostandfound";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$action = $_POST['action'] ?? '';

if ($action === "login") {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    $stmt = $conn->prepare("SELECT * FROM userss WHERE email = ? AND password = ?");
    $stmt->bind_param("ss", $email, $password);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows > 0) {
        $_SESSION['email'] = $email;
        echo "success";
    } else {
        echo "Invalid credentials";
    }

} elseif ($action === "signup") {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    $check = $conn->prepare("SELECT * FROM userss WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        echo "Email already registered";
    } else {
        $stmt = $conn->prepare("INSERT INTO userss (name, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $password);
        if ($stmt->execute()) {
            echo "signup_success";
        } else {
            echo "Signup failed";
        }
    }

} else {
    echo "Invalid action!";
}
?>
