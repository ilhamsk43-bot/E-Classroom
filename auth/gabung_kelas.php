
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

// Ambil kode kelas
$kodeKelas = strtoupper(trim($_POST['kodeKelas'] ?? ''));

if ($kodeKelas === '') {
    echo json_encode([
        'success' => false,
        'message' => 'Kode kelas wajib diisi.'
    ]);
    exit;
}

$siswaId = (int) $_SESSION['user_id'];

// Cari kelas berdasarkan kode
$stmt = $conn->prepare(
    "SELECT id FROM kelas WHERE kode_kelas = ?"
);

$stmt->bind_param("s", $kodeKelas);
$stmt->execute();

$result = $stmt->get_result();
$kelas = $result->fetch_assoc();
$stmt->close();

if (!$kelas) {
    echo json_encode([
        'success' => false,
        'message' => 'Kode kelas tidak ditemukan.'
    ]);
    exit;
}

$kelasId = (int) $kelas['id'];

// Periksa apakah siswa sudah bergabung
$cek = $conn->prepare(
    "SELECT id FROM anggota_kelas
     WHERE kelas_id = ? AND siswa_id = ?"
);

$cek->bind_param("ii", $kelasId, $siswaId);
$cek->execute();

$sudahGabung = $cek->get_result()->num_rows > 0;
$cek->close();

if ($sudahGabung) {
    echo json_encode([
        'success' => false,
        'message' => 'Anda sudah bergabung dengan kelas ini.'
    ]);
    exit;
}

// Masukkan siswa ke kelas
$insert = $conn->prepare(
    "INSERT INTO anggota_kelas (kelas_id, siswa_id)
     VALUES (?, ?)"
);

$insert->bind_param("ii", $kelasId, $siswaId);

if ($insert->execute()) {
    echo json_encode([
        'success' => true,
        'message' => 'Berhasil bergabung ke kelas!'
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Gagal bergabung ke kelas.'
    ]);
}

$insert->close();
$conn->close();
?>
