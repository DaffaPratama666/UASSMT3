<?php
header('Content-Type: application/json'); // Penting! Biar browser tau ini data JSON
include 'koneksi.php';

$query = mysqli_query($conn, "SELECT * FROM projects ORDER BY id DESC");
$data = [];

while($row = mysqli_fetch_assoc($query)) {
    $data[] = $row;
}

echo json_encode($data);
?>