<?php
$host = "db";
$user = "root";
$password = "root";
$database = "db_login_secure";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Koneksi database gagal.");
}
?>