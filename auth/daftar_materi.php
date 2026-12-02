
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

$user_id = $_SESSION['user_id'];

try {
    $sql = "
        SELECT
            materi.*,
            kelas.nama_kelas
        FROM materi
        INNER JOIN kelas
            ON materi.kelas_id = kelas.id
        WHERE kelas.guru_id = ?
        ORDER BY materi.id DESC
    ";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param("i", $user_id);

    $stmt->execute();

    $result = $stmt->get_result();

    $data = [];

    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }

    echo json_encode([
        'success' => true,
        'data' => $data
    ]);

    $stmt->close();

} catch (Throwable $e) {
    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Gagal mengambil data materi.'
    ]);
}
