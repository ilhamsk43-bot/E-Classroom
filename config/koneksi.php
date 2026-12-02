
<?php

// Konfigurasi database
$host = getenv("MYSQLHOST") ?: "127.0.0.1";
$port = (int) (getenv("MYSQLPORT") ?: 3307);
$username = getenv("MYSQLUSER") ?: "root";
$password = getenv("MYSQLPASSWORD") ?: "";
$database = getenv("MYSQLDATABASE") ?: "eclassroom";

// Koneksi database
$conn = new mysqli(
    $host,
    $username,
    $password,
    $database,
    $port
);

// Periksa koneksi
if ($conn->connect_error) {
    error_log("Database connection failed: " . $conn->connect_error);
    die("Koneksi database gagal. Silakan periksa konfigurasi server.");
}

// Set karakter
$conn->set_charset("utf8mb4");

?>
