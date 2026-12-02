
<?php
session_start();

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../config/koneksi.php';

// Pastikan guru sudah login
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

// Ambil data formulir
$kelasId = (int) ($_POST['kelas_id'] ?? 0);
$judul = trim($_POST['judul'] ?? '');
$deskripsi = trim($_POST['deskripsi'] ?? '');
$guruId = (int) $_SESSION['user_id'];

if ($kelasId <= 0 || $judul === '') {
    echo json_encode([
        'success' => false,
        'message' => 'Kelas dan judul materi wajib diisi.'
    ]);
    exit;
}

// Pastikan kelas milik guru yang login
$cek = $conn->prepare(
    "SELECT id FROM kelas WHERE id = ? AND guru_id = ?"
);
$cek->bind_param("ii", $kelasId, $guruId);
$cek->execute();

if ($cek->get_result()->num_rows === 0) {
    echo json_encode([
        'success' => false,
        'message' => 'Kelas tidak ditemukan atau bukan milik Anda.'
    ]);
    $cek->close();
    exit;
}
$cek->close();

// Siapkan folder upload
$folderUpload = __DIR__ . '/../uploads/materi/';

if (!is_dir($folderUpload)) {
    mkdir($folderUpload, 0775, true);
}

$namaFile = null;

// Proses file jika ada
if (
    isset($_FILES['file_materi']) &&
    $_FILES['file_materi']['error'] !== UPLOAD_ERR_NO_FILE
) {
    $file = $_FILES['file_materi'];

    if ($file['error'] !== UPLOAD_ERR_OK) {
        echo json_encode([
            'success' => false,
            'message' => 'Gagal mengunggah file.'
        ]);
        exit;
    }

    // Maksimal 10 MB
    if ($file['size'] > 10 * 1024 * 1024) {
        echo json_encode([
            'success' => false,
            'message' => 'Ukuran file maksimal 10 MB.'
        ]);
        exit;
    }

    // Jenis file yang diperbolehkan
    $ekstensi = strtolower(
        pathinfo($file['name'], PATHINFO_EXTENSION)
    );

    $ekstensiDiizinkan = [
        'pdf', 'doc', 'docx',
        'ppt', 'pptx', 'xls', 'xlsx',
        'jpg', 'jpeg', 'png'
    ];

    if (!in_array($ekstensi, $ekstensiDiizinkan, true)) {
        echo json_encode([
            'success' => false,
            'message' => 'Jenis file tidak diperbolehkan.'
        ]);
        exit;
    }

    // Nama file dibuat unik
    $namaFile = bin2hex(random_bytes(16)) . '.' . $ekstensi;
    $tujuan = $folderUpload . $namaFile;

    if (!move_uploaded_file($file['tmp_name'], $tujuan)) {
        echo json_encode([
            'success' => false,
            'message' => 'File gagal disimpan.'
        ]);
        exit;
    }
}

// Simpan data materi ke database
$stmt = $conn->prepare(
    "INSERT INTO materi
    (kelas_id, guru_id, judul, deskripsi, file_materi)
    VALUES (?, ?, ?, ?, ?)"
);

$stmt->bind_param(
    "iisss",
    $kelasId,
    $guruId,
    $judul,
    $deskripsi,
    $namaFile
);

if ($stmt->execute()) {
    echo json_encode([
        'success' => true,
        'message' => 'Materi berhasil diunggah!'
    ]);
} else {
    // Hapus file jika penyimpanan database gagal
    if ($namaFile !== null) {
        @unlink($folderUpload . $namaFile);
    }

    echo json_encode([
        'success' => false,
        'message' => 'Gagal menyimpan materi ke database.'
    ]);
}

$stmt->close();
$conn->close();
?>
