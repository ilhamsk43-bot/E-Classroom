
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
        'message' => 'Silakan login sebagai guru.'
    ]);
    exit;
}

$guruId = (int) $_SESSION['user_id'];
$tugasId = (int) ($_GET['tugas_id'] ?? 0);

if ($tugasId <= 0) {
    echo json_encode([
        'success' => false,
        'message' => 'ID tugas tidak valid.'
    ]);
    exit;
}

// Pastikan tugas milik guru yang sedang login
$stmt = $conn->prepare(
    "SELECT id, judul
     FROM tugas
     WHERE id = ? AND guru_id = ?"
);

$stmt->bind_param("ii", $tugasId, $guruId);
$stmt->execute();

$tugas = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$tugas) {
    echo json_encode([
        'success' => false,
        'message' => 'Tugas tidak ditemukan.'
    ]);
    exit;
}

// Ambil semua siswa yang sudah mengumpulkan tugas
$stmt = $conn->prepare(
    "SELECT
        pengumpulan_tugas.id,
        pengumpulan_tugas.jawaban,
        pengumpulan_tugas.file_tugas,
        pengumpulan_tugas.nilai,
        pengumpulan_tugas.komentar_guru,
        pengumpulan_tugas.dikumpulkan_pada,
        users.nama AS nama_siswa,
        users.username

     FROM pengumpulan_tugas

     INNER JOIN users
        ON pengumpulan_tugas.siswa_id = users.id

     WHERE pengumpulan_tugas.tugas_id = ?

     ORDER BY pengumpulan_tugas.dikumpulkan_pada DESC"
);

$stmt->bind_param("i", $tugasId);
$stmt->execute();

$result = $stmt->get_result();

$data = [];

while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode([
    'success' => true,
    'judul_tugas' => $tugas['judul'],
    'data' => $data
]);

$stmt->close();
$conn->close();
?>
