<?php
session_start();
include 'db.php';

$username = $_POST['username'];
$password = hash('sha256', $_POST['password']);

$sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 1) {
    $_SESSION['username'] = $username;
    header("Location: index.php");
} else {
    echo "❌ Username หรือ Password ไม่ถูกต้อง";
}
?>
