
<?php

// Ambil URL database dari Railway
$databaseUrl = getenv("DATABASE_URL");

// Jika DATABASE_URL tersedia, gunakan koneksi Railway
if (!empty($databaseUrl)) {

    $db = parse_url($databaseUrl);

    $host = $db["host"] ?? "";
    $username = isset($db["user"]) ? urldecode($db["user"]) : "";
    $password = isset($db["pass"]) ? urldecode($db["pass"]) : "";
    $database = isset($db["path"]) ? ltrim($db["path"], "/") : "";
    $port = $db["port"] ?? 3306;

} else {

    // Koneksi lokal XAMPP
    $host = "127.0.0.1";
    $username = "root";
    $password = "";
    $database = "eclassroom";
    $port = 3307;
}

// Buat koneksi MySQL
$conn = new mysqli(
    $host,
    $username,
    $password,
    $database,
    $port
);

// Periksa koneksi
if ($conn->connect_error) {
    die("Koneksi database gagal: " . $conn->connect_error);
}

// Atur karakter
$conn->set_charset("utf8mb4");

?>
