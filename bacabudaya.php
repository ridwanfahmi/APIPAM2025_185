<?php
include_once "koneks.php";
$id_user = $_GET['id_user'] ?? '';
// Jika id_user diisi, ambil data miliknya saja. 
// Jika id_user kosong, ambil SEMUA data.
if (!empty($id_user)) {
    // JOIN untuk mengambil kolom 'nama' dari tabel user
    $query = "SELECT culture.*, users.nama as nama_user 
              FROM culture 
              JOIN users ON culture.id_user = users.id_user 
              WHERE culture.id_user = '$id_user' 
              ORDER BY culture.nama_budaya";
} else {
    $query = "SELECT culture.*, users.nama as nama_user 
              FROM culture 
              JOIN users ON culture.id_user = users.id_user 
              ORDER BY culture.nama_budaya";
}
$result = mysqli_query($conn, $query);
$data = [];
while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}
echo json_encode($data);
mysqli_close($conn);
?>