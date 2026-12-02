
<?php
session_start();

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../config/koneksi.php';

// Pastikan pengguna adalah siswa
if (
    !isset($_SESSION['user_id']) ||
    !isset($_SESSION['role']) ||
    $_SESSION['role'] !== 'siswa'
) {
    echo json_encode([
        'success' => false,
        'message' => 'Silakan login sebagai siswa.'
    ]);
    exit;
}

$siswaId = (int) $_SESSION['user_id'];

$tugasId = (int) ($_POST['tugas_id'] ?? 0);
$jawaban = trim($_POST['jawaban'] ?? '');

if ($tugasId <= 0) {
    echo json_encode([
        'success' => false,
        'message' => 'Tugas tidak valid.'
    ]);
    exit;
}

// Pastikan tugas berasal dari kelas yang diikuti siswa
$cek = $conn->prepare(
    "SELECT tugas.id
     FROM tugas
     INNER JOIN anggota_kelas
        ON anggota_kelas.kelas_id = tugas.kelas_id
     WHERE tugas.id = ?
     AND anggota_kelas.siswa_id = ?"
);

$cek->bind_param("ii", $tugasId, $siswaId);
$cek->execute();

if ($cek->get_result()->num_rows === 0) {
    echo json_encode([
        'success' => false,
        'message' => 'Tugas tidak ditemukan atau bukan dari kelas Anda.'
    ]);
    $cek->close();
    exit;
}

$cek->close();

// Periksa apakah siswa sudah mengumpulkan tugas
$cek = $conn->prepare(
    "SELECT id FROM pengumpulan_tugas
     WHERE tugas_id = ? AND siswa_id = ?"
);

$cek->bind_param("ii", $tugasId, $siswaId);
$cek->execute();

if ($cek->get_result()->num_rows > 0) {
    echo json_encode([
        'success' => false,
        'message' => 'Anda sudah mengumpulkan tugas ini.'
    ]);
    $cek->close();
    exit;
}

$cek->close();

// Proses file jika ada
$namaFile = null;

if (
    isset($_FILES['file_tugas']) &&
    $_FILES['file_tugas']['error'] !== UPLOAD_ERR_NO_FILE
) {
    if ($_FILES['file_tugas']['error'] !== UPLOAD_ERR_OK) {
        echo json_encode([
            'success' => false,
            'message' => 'Gagal menerima file.'
        ]);
        exit;
    }

    $file = $_FILES['file_tugas'];

    // Batas ukuran file 5 MB
    if ($file['size'] > 5 * 1024 * 1024) {
        echo json_encode([
            'success' => false,
            'message' => 'Ukuran file maksimal 5 MB.'
        ]);
        exit;
    }

    // Jenis file yang diperbolehkan
    $ekstensiDiizinkan = [
        'pdf', 'doc', 'docx',
        'jpg', 'jpeg', 'png',
        'txt'
    ];

    $ekstensi = strtolower(
        pathinfo($file['name'], PATHINFO_EXTENSION)
    );

    if (!in_array($ekstensi, $ekstensiDiizinkan, true)) {
        echo json_encode([
            'success' => false,
            'message' => 'Format file tidak diperbolehkan.'
        ]);
        exit;
    }

    $namaFile = bin2hex(random_bytes(16)) . '.' . $ekstensi;

    $folderUpload = __DIR__ . '/../uploads/tugas/';

    if (!is_dir($folderUpload)) {
        mkdir($folderUpload, 0755, true);
    }

    if (!move_uploaded_file(
        $file['tmp_name'],
        $folderUpload . $namaFile
    )) {
        echo json_encode([
            'success' => false,
            'message' => 'Gagal menyimpan file tugas.'
        ]);
        exit;
    }
}

// Minimal harus ada jawaban atau file
if ($jawaban === '' && $namaFile === null) {
    echo json_encode([
        'success' => false,
        'message' => 'Tuliskan jawaban atau lampirkan file.'
    ]);
    exit;
}

// Simpan pengumpulan ke database
$stmt = $conn->prepare(
    "INSERT INTO pengumpulan_tugas
     (tugas_id, siswa_id, jawaban, file_tugas)
     VALUES (?, ?, ?, ?)"
);

$stmt->bind_param(
    "iiss",
    $tugasId,
    $siswaId,
    $jawaban,
    $namaFile
);

if ($stmt->execute()) {
    echo json_encode([
        'success' => true,
        'message' => 'Tugas berhasil dikumpulkan!'
    ]);
} else {
    if ($namaFile !== null) {
        @unlink(__DIR__ . '/../uploads/tugas/' . $namaFile);
    }

    echo json_encode([
        'success' => false,
        'message' => 'Gagal menyimpan pengumpulan tugas.'
    ]);
}

$stmt->close();
$conn->close();
?>
