
<?php
session_start();

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        'success' => false,
        'message' => 'Metode permintaan tidak diizinkan.'
    ]);
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
$role = $_POST['role'] ?? '';

if ($username === '' || $password === '' || $role === '') {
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

$stmt = $conn->prepare(
    "SELECT id, nama, username, password, role
     FROM users
     WHERE username = ? AND role = ?"
);

$stmt->bind_param("ss", $username, $role);
$stmt->execute();

$result = $stmt->get_result();
$user = $result->fetch_assoc();

$stmt->close();

if (!$user || !password_verify($password, $user['password'])) {
    echo json_encode([
        'success' => false,
        'message' => 'Username, password, atau jenis akun salah.'
    ]);
    exit;
}

session_regenerate_id(true);

$_SESSION['user_id'] = $user['id'];
$_SESSION['nama'] = $user['nama'];
$_SESSION['username'] = $user['username'];
$_SESSION['role'] = $user['role'];

if ($user['role'] === 'guru') {
    $redirect = 'guru.html';
} else {
    $redirect = 'siswa.html';
}

echo json_encode([
    'success' => true,
    'message' => 'Login berhasil.',
    'redirect' => $redirect
]);

$conn->close();
?>
