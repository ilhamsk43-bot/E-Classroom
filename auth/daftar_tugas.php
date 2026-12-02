
<?php
session_start();

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../config/koneksi.php';

// Pastikan login sebagai guru
if (
    !isset($_SESSION['user_id']) ||
    !isset($_SESSION['role']) ||
    $_SESSION['role'] !== 'guru'
) {
    echo json_encode([
        'success' => false,
        'message' => 'Silakan login sebagai guru terlebih dahulu.'
    ]);
    exit;
}

$guruId = (int) $_SESSION['user_id'];

// Ambil daftar tugas milik guru
$stmt = $conn->prepare(
    "SELECT
        tugas.id,
        tugas.judul,
        tugas.deskripsi,
        tugas.batas_waktu,
        tugas.created_at,
        tugas.file_lampiran,
        kelas.nama_kelas,
        kelas.mapel
     FROM tugas
     INNER JOIN kelas
        ON tugas.kelas_id = kelas.id
     WHERE tugas.guru_id = ?
     ORDER BY tugas.id DESC"
);

$stmt->bind_param("i", $guruId);
$stmt->execute();

$result = $stmt->get_result();

$dataTugas = [];

while ($row = $result->fetch_assoc()) {
    $dataTugas[] = $row;
}

echo json_encode([
    'success' => true,
    'data' => $dataTugas
]);

$stmt->close();
$conn->close();
?>
