<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_porto";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    // Kalau gagal, kirim error JSON
    echo json_encode(["status" => "error", "message" => "Koneksi Database Gagal"]);
    exit;
}
?>