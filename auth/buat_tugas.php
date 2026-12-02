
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

// Ambil data formulir
$kelasId = (int) ($_POST['kelas_id'] ?? 0);
$judul = trim($_POST['judul'] ?? '');
$deskripsi = trim($_POST['deskripsi'] ?? '');
$batasWaktu = trim($_POST['batas_waktu'] ?? '');

$guruId = (int) $_SESSION['user_id'];

// Validasi
if ($kelasId <= 0 || $judul === '') {
    echo json_encode([
        'success' => false,
        'message' => 'Kelas dan judul tugas wajib diisi.'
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

// ======================================
// PROSES FILE LAMPIRAN
// ======================================

$namaFile = null;
$folderUpload = __DIR__ . '/../uploads/tugas/';

if (
    !is_dir($folderUpload) &&
    !mkdir($folderUpload, 0755, true)
) {
    echo json_encode([
        'success' => false,
        'message' => 'Folder upload tidak dapat dibuat.'
    ]);
    exit;
}

if (
    isset($_FILES['file_lampiran']) &&
    $_FILES['file_lampiran']['error'] !== UPLOAD_ERR_NO_FILE
) {
    $file = $_FILES['file_lampiran'];

    if ($file['error'] !== UPLOAD_ERR_OK) {
        echo json_encode([
            'success' => false,
            'message' => 'Terjadi kesalahan saat mengunggah file.'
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

    $ekstensi = strtolower(
        pathinfo($file['name'], PATHINFO_EXTENSION)
    );

    $tipeDiizinkan = [
        'pdf' => 'application/pdf',
        'doc' => 'application/msword',
        'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
    ];

    if (!isset($tipeDiizinkan[$ekstensi])) {
        echo json_encode([
            'success' => false,
            'message' => 'Hanya file PDF dan Word yang diperbolehkan.'
        ]);
        exit;
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mimeFile = $finfo->file($file['tmp_name']);

    if ($mimeFile !== $tipeDiizinkan[$ekstensi]) {
        echo json_encode([
            'success' => false,
            'message' => 'Jenis file tidak sesuai dengan ekstensi.'
        ]);
        exit;
    }

    // Buat nama file unik
    $namaFile = bin2hex(random_bytes(16)) . '.' . $ekstensi;

    if (!move_uploaded_file(
        $file['tmp_name'],
        $folderUpload . $namaFile
    )) {
        echo json_encode([
            'success' => false,
            'message' => 'Gagal menyimpan file lampiran.'
        ]);
        exit;
    }
}

// ======================================
// SIMPAN TUGAS KE DATABASE
// ======================================

if ($batasWaktu === '') {
    $stmt = $conn->prepare(
        "INSERT INTO tugas
        (kelas_id, guru_id, judul, deskripsi, batas_waktu, file_lampiran)
        VALUES (?, ?, ?, ?, NULL, ?)"
    );

    $stmt->bind_param(
        "iisss",
        $kelasId,
        $guruId,
        $judul,
        $deskripsi,
        $namaFile
    );

} else {
    $tanggal = str_replace('T', ' ', $batasWaktu);

    if (strlen($tanggal) === 16) {
        $tanggal .= ':00';
    }

    $tanggalObj = DateTime::createFromFormat(
        'Y-m-d H:i:s',
        $tanggal
    );

    if (
        !$tanggalObj ||
        $tanggalObj->format('Y-m-d H:i:s') !== $tanggal
    ) {
        if ($namaFile !== null) {
            @unlink($folderUpload . $namaFile);
        }

        echo json_encode([
            'success' => false,
            'message' => 'Format batas waktu tidak valid.'
        ]);
        exit;
    }

    $stmt = $conn->prepare(
        "INSERT INTO tugas
        (kelas_id, guru_id, judul, deskripsi, batas_waktu, file_lampiran)
        VALUES (?, ?, ?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "iissss",
        $kelasId,
        $guruId,
        $judul,
        $deskripsi,
        $tanggal,
        $namaFile
    );
}

if ($stmt->execute()) {
    echo json_encode([
        'success' => true,
        'message' => 'Tugas berhasil dibuat!'
    ]);
} else {
    if ($namaFile !== null) {
        @unlink($folderUpload . $namaFile);
    }

    echo json_encode([
        'success' => false,
        'message' => 'Gagal menyimpan tugas.'
    ]);
}

$stmt->close();
$conn->close();
?>
