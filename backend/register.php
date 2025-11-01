<?php
include '../config.php';
session_start();

$username = $_POST['username'];
$password = $_POST['password'];

$result = $conn->query("SELECT * FROM User WHERE UserName='$username'");

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    if (password_verify($password, $user['Password'])) {
        $_SESSION['username'] = $user['UserName'];
        echo "Login berhasil!";
    } else {
        echo "Password salah!";
    }
} else {
    echo "User tidak ditemukan!";
}
?>
