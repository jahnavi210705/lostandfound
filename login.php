<?php
session_start();

$host = "localhost";
$user = "root";
$pass = "";
$db = "lostandfound";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if ($user && password_verify($password, $user['password'])) {
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    echo "success";
} else {
    echo "invalid";
}
$conn->close();
?>
<?php
session_start();
$host = "localhost";
$user = "root";
$pass = "";
$db = "lostandfound";
$conn = new mysqli($host, $user, $pass, $db);

$email = $_POST['email'] ?? '';

$password = $_POST['password'];

$stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
$stmt->bind_param("ss", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 1) {
    $user = $result->fetch_assoc();
    if (password_verify($password, $user['password'])) {
        $_SESSION['user'] = $user['name'];
        echo "success";
    } else {
        echo "invalid";
    }
} else {
    echo "invalid";
}
?>
