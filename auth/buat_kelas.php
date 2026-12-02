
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
        'message' => 'Silakan login sebagai guru terlebih dahulu.'
    ]);
    exit;
}

// Ambil data dari JavaScript
$namaKelas = trim($_POST['namaKelas'] ?? '');
$mapel = trim($_POST['mapel'] ?? '');

if ($namaKelas === '' || $mapel === '') {
    echo json_encode([
        'success' => false,
        'message' => 'Nama kelas dan mata pelajaran wajib diisi.'
    ]);
    exit;
}

$guruId = (int) $_SESSION['user_id'];

// Buat kode kelas unik
do {
    $kodeKelas = strtoupper(bin2hex(random_bytes(3)));

    $cek = $conn->prepare(
        "SELECT id FROM kelas WHERE kode_kelas = ?"
    );

    $cek->bind_param("s", $kodeKelas);
    $cek->execute();

    $hasil = $cek->get_result();
    $sudahAda = $hasil->num_rows > 0;

    $cek->close();

} while ($sudahAda);

// Simpan kelas ke database
$stmt = $conn->prepare(
    "INSERT INTO kelas (nama_kelas, mapel, kode_kelas, guru_id)
     VALUES (?, ?, ?, ?)"
);

$stmt->bind_param(
    "sssi",
    $namaKelas,
    $mapel,
    $kodeKelas,
    $guruId
);

if ($stmt->execute()) {
    echo json_encode([
        'success' => true,
        'message' => 'Kelas berhasil dibuat!',
        'kodeKelas' => $kodeKelas
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Gagal menyimpan kelas.'
    ]);
}

$stmt->close();
$conn->close();
?>
