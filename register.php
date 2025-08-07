<?php
require 'conn.php';
require 'vendor/autoload.php';

$data = json_decode(file_get_contents("php://input"), true);

$Email = filter_var($data["Email"] ?? '', FILTER_VALIDATE_EMAIL);
$Password = $data["Password"] ?? '';
$FirstName = htmlspecialchars(trim($data["FirstName"] ?? ''));
$LastName = htmlspecialchars(trim($data["LastName"] ?? ''));
$Role = $data["Role"] ?? '';
$Department = $data["Department"] ?? '';
$PasswordHash = password_hash($Password, PASSWORD_BCRYPT);

if (!$Email || strlen($Password) < 6) {
    http_response_code(422);
    echo json_encode(["message" => "Invalid email or password"]);
    exit;
}

$sql = "INSERT INTO [user] (FirstName, LastName, Email, PasswordHash, Role, Department) VALUES (?, ?, ?, ?, ?, ?)";
$params = [$FirstName, $LastName, $Email, $PasswordHash, $Role, $Department];

$stmt = sqlsrv_query($conn, $sql, $params);

if ($stmt) {
    http_response_code(201);
    echo json_encode(["message" => "User registered"]);
} else {
    http_response_code(409);
    echo json_encode(["error" => "Email may already exist", "details" => sqlsrv_errors()]);
}
