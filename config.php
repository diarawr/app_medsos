<?php
$host = "localhost";
$user = "root";
$pass = "diar12345";
$db   = "db_medsos";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>
