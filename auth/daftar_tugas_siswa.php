
<?php
session_start();

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../config/koneksi.php';

// ======================================
// 1. PASTIKAN LOGIN SEBAGAI SISWA
// ======================================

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

$siswaId = (int) $_SESSION['user_id'];

// ======================================
// 2. AMBIL DAFTAR TUGAS DAN NILAI SISWA
// ======================================

$stmt = $conn->prepare(
    "SELECT
        tugas.id,
        tugas.judul,
        tugas.deskripsi,
        tugas.batas_waktu,
        tugas.created_at,
        tugas.file_lampiran,

        kelas.nama_kelas,
        kelas.mapel,

        users.nama AS nama_guru,

        pengumpulan_tugas.id AS pengumpulan_id,
        pengumpulan_tugas.dikumpulkan_pada AS tanggal_pengumpulan,

        pengumpulan_tugas.nilai,
        pengumpulan_tugas.komentar_guru,

        CASE
            WHEN pengumpulan_tugas.id IS NOT NULL THEN 1
            ELSE 0
        END AS sudah_dikumpulkan

     FROM anggota_kelas

     INNER JOIN kelas
        ON anggota_kelas.kelas_id = kelas.id

     INNER JOIN tugas
        ON tugas.kelas_id = kelas.id

     INNER JOIN users
        ON tugas.guru_id = users.id

     LEFT JOIN pengumpulan_tugas
        ON pengumpulan_tugas.tugas_id = tugas.id
        AND pengumpulan_tugas.siswa_id = anggota_kelas.siswa_id

     WHERE anggota_kelas.siswa_id = ?

     ORDER BY tugas.id DESC"
);

if (!$stmt) {
    echo json_encode([
        'success' => false,
        'message' => 'Gagal menyiapkan query database.'
    ]);
    exit;
}

$stmt->bind_param("i", $siswaId);

if (!$stmt->execute()) {
    echo json_encode([
        'success' => false,
        'message' => 'Gagal mengambil daftar tugas.'
    ]);

    $stmt->close();
    $conn->close();
    exit;
}

// ======================================
// 3. AMBIL HASIL QUERY
// ======================================

$result = $stmt->get_result();

$dataTugas = [];

while ($row = $result->fetch_assoc()) {
    $dataTugas[] = $row;
}

// ======================================
// 4. KIRIM DATA KE JAVASCRIPT
// ======================================

echo json_encode([
    'success' => true,
    'data' => $dataTugas
]);

$stmt->close();
$conn->close();
?>
