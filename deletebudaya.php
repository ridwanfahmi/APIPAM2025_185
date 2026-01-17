<?php
include "koneks.php";

header("Content-Type: application/json");

// Ambil id dari URL (DELETE /deletebudaya.php/{id})
$id_culture = $_GET['id_culture'] ?? null;

if ($id_culture == null) {
    http_response_code(400);
    echo json_encode([
        "status" => false,
        "message" => "ID budaya tidak ditemukan"
    ]);
    exit;
}

$query = mysqli_query(
    $conn,
    "DELETE FROM culture WHERE id_culture = '$id_culture'"
);

if ($query) {
    echo json_encode([
        "status" => true,
        "message" => "Data budaya berhasil dihapus"
    ]);
} else {
    http_response_code(500);
    echo json_encode([
        "status" => false,
        "message" => "Gagal menghapus data budaya"
    ]);
}
