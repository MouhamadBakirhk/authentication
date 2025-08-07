<?php
require 'conn.php';
require 'vendor/autoload.php';
use Firebase\JWT\JWT;

$secret = "your_secret_key";
$data = json_decode(file_get_contents("php://input"), true);
$Email = $data['Email'] ?? '';
$Password = $data['Password'] ?? '';

$sql = "SELECT * FROM [user] WHERE Email = ?";
$stmt = sqlsrv_query($conn, $sql, [$Email]);
$user = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);

if ($user && password_verify($Password, $user['PasswordHash'])) {
    $payload = [
        "uid" => $user['ID'],
        "email" => $user['Email'],
        "iat" => time(),
        "exp" => time() + 3600
    ];
    $jwt = JWT::encode($payload, $secret, 'HS256');
    echo json_encode(["token" => $jwt]);
} else {
    http_response_code(401);
    echo json_encode(["message" => "Invalid credentials"]);
}
