<?php

// Konfigurasi database
$host = getenv("DB_HOST") ?: "127.0.0.1";
$port = getenv("DB_PORT") ?: "3307";
$username = getenv("DB_USERNAME") ?: "root";
$password = getenv("DB_PASSWORD") ?: "dtAGzOrMwRCHwUydlShxlrRaYjNIxnFy";
$database = getenv("DB_DATABASE") ?: "eclassroom";

// Koneksi MySQL
$conn = new mysqli(
    $host,
    $username,
    $password,
    $database,
    (int)$port
);

// Periksa koneksi
if ($conn->connect_error) {
    error_log("Database connection failed: " . $conn->connect_error);
    die("Koneksi database gagal. Silakan coba kembali.");
}

// Gunakan UTF-8
$conn->set_charset("utf8mb4");

?>