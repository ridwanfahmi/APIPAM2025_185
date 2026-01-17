<?php
include "koneks.php";

$data = json_decode(file_get_contents("php://input"), true);

$id_culture  = $data['id_culture'];
$nama        = $data['nama_budaya'];
$kategori    = $data['kategori'];
$deskripsi   = $data['deskripsi'];

$query = mysqli_query($conn,
    "UPDATE culture SET 
        nama_budaya='$nama',
        kategori='$kategori',
        deskripsi='$deskripsi'
     WHERE id_culture='$id_culture'"
);

if ($query) {
    echo json_encode(["message" => "Update berhasil"]);
} else {
    http_response_code(400);
    echo json_encode(["message" => "Update gagal"]);
}
?>