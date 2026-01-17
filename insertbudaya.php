<?php
include_once "koneks.php";

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

// Ambil data JSON
$json = file_get_contents("php://input");
$data = json_decode($json, true);

// Ambil field
$nama_budaya = $data['nama_budaya'] ?? '';
$kategori    = $data['kategori'] ?? '';
$deskripsi   = $data['deskripsi'] ?? '';
$id_user     = $data['id_user'] ?? 0;

// ================= VALIDASI KOSONG =================
if (
    empty($nama_budaya) ||
    empty($kategori) ||
    empty($deskripsi) ||
    empty($id_user)
) {
    http_response_code(400);
    echo json_encode([
        "status" => false,
        "message" => "Data tidak boleh kosong"
    ]);
    exit;
}

// ================= VALIDASI KATEGORI =================
$kategori_valid = [
    "Seni",
    "Adat dan Tradisi",
    "Filosofi dan Nilai",
    "Kuliner"
];

if (!in_array($kategori, $kategori_valid)) {
    http_response_code(400);
    echo json_encode([
        "status" => false,
        "message" => "Kategori tidak valid"
    ]);
    exit;
}

// ================= INSERT DATABASE =================
$query = mysqli_query($conn, "
    INSERT INTO culture (nama_budaya, kategori, deskripsi, id_user)
    VALUES ('$nama_budaya', '$kategori', '$deskripsi', '$id_user')
");

if (mysqli_affected_rows($conn) > 0) {
    echo json_encode([
        "status" => true,
        "message" => "Data budaya berhasil ditambahkan"
    ]);
} else {
    http_response_code(500);
    echo json_encode([
        "status" => false,
        "message" => "Gagal menambahkan data budaya"
    ]);
}
?>
