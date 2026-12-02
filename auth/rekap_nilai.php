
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
$kelasId = (int) ($_GET['kelas_id'] ?? 0);

if ($kelasId <= 0) {
    echo json_encode([
        'success' => false,
        'message' => 'ID kelas tidak valid.'
    ]);
    exit;
}

// Pastikan kelas milik guru yang login
$stmt = $conn->prepare(
    "SELECT id, nama_kelas
     FROM kelas
     WHERE id = ? AND guru_id = ?"
);

$stmt->bind_param("ii", $kelasId, $guruId);
$stmt->execute();

$kelas = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$kelas) {
    echo json_encode([
        'success' => false,
        'message' => 'Kelas tidak ditemukan.'
    ]);
    exit;
}

// Ambil rekap seluruh siswa dan tugas dalam kelas
$stmt = $conn->prepare(
    "SELECT
        users.id AS siswa_id,
        users.nama AS nama_siswa,
        users.username,
        tugas.id AS tugas_id,
        tugas.judul AS judul_tugas,
        pengumpulan_tugas.id AS pengumpulan_id,
        pengumpulan_tugas.nilai,
        pengumpulan_tugas.komentar_guru,
        pengumpulan_tugas.dikumpulkan_pada

     FROM anggota_kelas

     INNER JOIN users
        ON anggota_kelas.siswa_id = users.id

     INNER JOIN kelas
        ON anggota_kelas.kelas_id = kelas.id

     INNER JOIN tugas
        ON tugas.kelas_id = kelas.id

     LEFT JOIN pengumpulan_tugas
        ON pengumpulan_tugas.tugas_id = tugas.id
        AND pengumpulan_tugas.siswa_id = users.id

     WHERE kelas.id = ?
       AND kelas.guru_id = ?

     ORDER BY users.nama ASC, tugas.created_at ASC"
);

$stmt->bind_param("ii", $kelasId, $guruId);
$stmt->execute();

$result = $stmt->get_result();

$data = [];

while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode([
    'success' => true,
    'nama_kelas' => $kelas['nama_kelas'],
    'data' => $data
]);

$stmt->close();
$conn->close();
?>
