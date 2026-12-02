
<?php
session_start();

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../config/koneksi.php';

// Pastikan pengguna login sebagai siswa
if (
    !isset($_SESSION['user_id']) ||
    !isset($_SESSION['role']) ||
    $_SESSION['role'] !== 'siswa'
) {
    echo json_encode([
        'success' => false,
        'message' => 'Silakan login sebagai siswa terlebih dahulu.'
    ]);
    exit;
}

$siswaId = (int) $_SESSION['user_id'];

// Ambil kelas yang diikuti siswa
$stmt = $conn->prepare(
    "SELECT
        kelas.id,
        kelas.nama_kelas,
        kelas.mapel,
        kelas.kode_kelas,
        users.nama AS nama_guru
     FROM anggota_kelas
     INNER JOIN kelas
        ON anggota_kelas.kelas_id = kelas.id
     INNER JOIN users
        ON kelas.guru_id = users.id
     WHERE anggota_kelas.siswa_id = ?
     ORDER BY anggota_kelas.joined_at DESC"
);

$stmt->bind_param("i", $siswaId);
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
