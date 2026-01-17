<?php
include_once "koneks.php";

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

$data = json_decode(file_get_contents("php://input"), true);

$nama     = $data['nama'] ?? '';
$email    = $data['email'] ?? '';
$password = $data['password'] ?? '';

if (!empty($password)) {
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
}

if (empty($nama) || empty($email) || empty($password)) {
    http_response_code(400);
    echo json_encode([
        "status" => false,
        "message" => "Data tidak boleh kosong"
    ]);
    exit;
}

/* cek email sudah terdaftar */
$stmt = $conn->prepare("SELECT id_user FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    http_response_code(409);
    echo json_encode([
        "status" => false,
        "message" => "Email sudah terdaftar"
    ]);
    exit;
}
$stmt->close();

/* insert user */
$stmt = $conn->prepare(
    "INSERT INTO users (nama, email, password) VALUES (?, ?, ?)"
);
$stmt->bind_param("sss", $nama, $email, $hashed_password);

if ($stmt->execute()) {
    echo json_encode([
        "status" => true,
        "message" => "Registrasi berhasil"
    ]);
} else {
    http_response_code(500);
    echo json_encode([
        "status" => false,
        "message" => "Registrasi gagal"
    ]);
}

$stmt->close();
$conn->close();
?>
