<?php
$host = "localhost";
$user = "root";
$pass = "root";  // ganti kalau password MySQL kamu berbeda
$db   = "absensi";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi ke database gagal: " . $conn->connect_error);
}
?>
