
<?php
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        'success' => false,
        'message' => 'Metode permintaan tidak diizinkan.'
    ]);
    exit;
}

$nama = trim($_POST['nama'] ?? '');
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
$role = $_POST['role'] ?? '';

if ($nama === '' || $username === '' || $password === '' || $role === '') {
    echo json_encode([
        'success' => false,
        'message' => 'Semua kolom wajib diisi.'
    ]);
    exit;
}

if (!in_array($role, ['guru', 'siswa'], true)) {
    echo json_encode([
        'success' => false,
        'message' => 'Jenis akun tidak valid.'
    ]);
    exit;
}

if (strlen($password) < 8) {
    echo json_encode([
        'success' => false,
        'message' => 'Password minimal 8 karakter.'
    ]);
    exit;
}

$stmt = $conn->prepare(
    "SELECT id FROM users WHERE username = ?"
);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo json_encode([
        'success' => false,
        'message' => 'Username sudah digunakan.'
    ]);
    $stmt->close();
    exit;
}

$stmt->close();

$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

$stmt = $conn->prepare(
    "INSERT INTO users (nama, username, password, role)
     VALUES (?, ?, ?, ?)"
);

$stmt->bind_param(
    "ssss",
    $nama,
    $username,
    $hashedPassword,
    $role
);

if ($stmt->execute()) {
    echo json_encode([
        'success' => true,
        'message' => 'Pendaftaran berhasil. Silakan login.'
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Pendaftaran gagal.'
    ]);
}

$stmt->close();
$conn->close();
?>
