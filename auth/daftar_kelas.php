
<?php
session_start();

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../config/koneksi.php';

// Pastikan pengguna sudah login sebagai guru
if (
    !isset($_SESSION['user_id']) ||
    !isset($_SESSION['role']) ||
    $_SESSION['role'] !== 'guru'
) {
    echo json_encode([
        'success' => false,
        'message' => 'Akses ditolak. Silakan login sebagai guru.'
    ]);
    exit;
}

$guruId = (int) $_SESSION['user_id'];

// Ambil kelas milik guru yang sedang login
$stmt = $conn->prepare(
    "SELECT
        kelas.id,
        kelas.nama_kelas,
        kelas.mapel,
        kelas.kode_kelas,
        users.nama AS nama_guru
     FROM kelas
     INNER JOIN users
        ON kelas.guru_id = users.id
     WHERE kelas.guru_id = ?
     ORDER BY kelas.id DESC"
);

$stmt->bind_param("i", $guruId);
$stmt->execute();

$result = $stmt->get_result();

$daftarKelas = [];

while ($row = $result->fetch_assoc()) {
    $daftarKelas[] = $row;
}

echo json_encode([
    'success' => true,
    'data' => $daftarKelas
]);

$stmt->close();
$conn->close();
?>
