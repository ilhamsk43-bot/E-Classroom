
<?php
session_start();

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../config/koneksi.php';

// Pastikan siswa sudah login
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

// Ambil materi dari kelas yang diikuti siswa
$stmt = $conn->prepare(
    "SELECT
        materi.id,
        materi.judul,
        materi.deskripsi,
        materi.file_materi,
        materi.created_at,
        kelas.nama_kelas,
        kelas.mapel,
        users.nama AS nama_guru
     FROM anggota_kelas
     INNER JOIN kelas
        ON anggota_kelas.kelas_id = kelas.id
     INNER JOIN materi
        ON materi.kelas_id = kelas.id
     INNER JOIN users
        ON materi.guru_id = users.id
     WHERE anggota_kelas.siswa_id = ?
     ORDER BY materi.id DESC"
);

$stmt->bind_param("i", $siswaId);
$stmt->execute();

$result = $stmt->get_result();

$dataMateri = [];

while ($row = $result->fetch_assoc()) {
    $dataMateri[] = $row;
}

echo json_encode([
    'success' => true,
    'data' => $dataMateri
]);

$stmt->close();
$conn->close();
?>
