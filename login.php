<?php
include_once "koneks.php";
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

$json = file_get_contents("php://input");
$data = json_decode($json, true);

$email    = $data['email'] ?? '';
$password = $data['password'] ?? '';

if (empty($email) || empty($password)) {
    http_response_code(400);
    echo json_encode([
        "status" => false,
        "message" => "Email dan password wajib diisi"
    ]);
    exit;
}

$query = mysqli_query($conn,
    "SELECT * FROM users WHERE email='$email'"
);

if (mysqli_num_rows($query) > 0) {
    $user = mysqli_fetch_assoc($query);

    if (password_verify($password, $user['password'])) {
        echo json_encode([
            "status" => true,
            "message" => "Login berhasil",
            "data" => [
                "id_user" => $user['id_user'],
                "nama" => $user['nama'],
                "email" => $user['email']
            ]
        ]);
    } else {
        http_response_code(401);
        echo json_encode([
            "status" => false,
            "message" => "Email atau password salah"
        ]);
    }
} else {
    http_response_code(401);
    echo json_encode([
        "status" => false,
        "message" => "Email atau password salah"
    ]);
}
?>
