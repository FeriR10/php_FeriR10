<?php
$conn = mysqli_connect("localhost", "root", "", "testdb");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
