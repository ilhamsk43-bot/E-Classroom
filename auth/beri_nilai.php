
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

$pengumpulanId = (int) ($_POST['pengumpulan_id'] ?? 0);
$nilai = $_POST['nilai'] ?? '';
$komentar = trim($_POST['komentar_guru'] ?? '');

// Validasi
if ($pengumpulanId <= 0 || $nilai === '' || !is_numeric($nilai)) {
    echo json_encode([
        'success' => false,
        'message' => 'Data nilai tidak valid.'
    ]);
    exit;
}

$nilai = (float) $nilai;

if ($nilai < 0 || $nilai > 100) {
    echo json_encode([
        'success' => false,
        'message' => 'Nilai harus antara 0 sampai 100.'
    ]);
    exit;
}

// Pastikan pengumpulan tugas milik kelas guru
$stmt = $conn->prepare(
    "SELECT pengumpulan_tugas.id
     FROM pengumpulan_tugas
     INNER JOIN tugas
        ON pengumpulan_tugas.tugas_id = tugas.id
     WHERE pengumpulan_tugas.id = ?
       AND tugas.guru_id = ?"
);

$stmt->bind_param("ii", $pengumpulanId, $guruId);
$stmt->execute();

$hasil = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$hasil) {
    echo json_encode([
        'success' => false,
        'message' => 'Pengumpulan tugas tidak ditemukan.'
    ]);
    exit;
}

// Simpan nilai dan komentar
$stmt = $conn->prepare(
    "UPDATE pengumpulan_tugas
     SET nilai = ?, komentar_guru = ?
     WHERE id = ?"
);

$stmt->bind_param("dsi", $nilai, $komentar, $pengumpulanId);

if ($stmt->execute()) {
    echo json_encode([
        'success' => true,
        'message' => 'Nilai dan komentar berhasil disimpan.'
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Gagal menyimpan nilai.'
    ]);
}

$stmt->close();
$conn->close();
?>
