<?php 
//konfigurasi database
$host = "localhost";
$username = "root";
$password = "";
$database = "db_simaset";

//membuat koneksi me MYSQL 
$conn = new mysqli(
    $host,
    $username,
    $password,
    $database,
);

// memeriksa koeksi
if ($conn->connect_error) {
    die("koneksi database gagal:" . $conn->connect_error);
}

//Mengatur karekter database
$conn->set_charset("utf8mb4");

?>