<?php
include '../config.php';
session_start();

if (!isset($_SESSION['username'])) {
    die("Harus login dulu.");
}

$text = $_POST['text'];
$date = date('Y-m-d');
$time = date('H:i:s');
$user = $_SESSION['username'];

$sql = "INSERT INTO Post (Date, Time, Text, UserName)
        VALUES ('$date', '$time', '$text', '$user')";

if ($conn->query($sql)) {
    echo "Postingan berhasil dibuat!";
} else {
    echo "Error: " . $conn->error;
}
?>
