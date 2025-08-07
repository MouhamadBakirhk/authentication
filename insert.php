<?php
include "conn.php";
require 'vendor/autoload.php';
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

$secretKey = "your_secret_key";

$data = json_decode(file_get_contents("php://input"), true);

$FirstName       = $data["FirstName"] ?? null;
$LastName        = $data["LastName"] ?? null;
$Email           = $data["Email"] ?? null;
$Password        = $data["Password"] ?? "";
$PasswordHash    = password_hash($Password, PASSWORD_DEFAULT);
$Role            = $data["Role"] ?? null;
$Department      = $data["Department"] ?? null;
$IsActive        = $data["isActive"] ?? 1;
$ProfileImageUrl = $data["profile"] ?? null;
$LastSeenDate    = $data["lastSeen"] ?? null;
$createDate      = $data["createDate"] ?? date("Y-m-d H:i:s");
$updateDate      = $data["UpdateDate"] ?? date("Y-m-d H:i:s");

$sql = "INSERT INTO [user] 
    (FirstName, LastName, Email, PasswordHash, Role, Department, IsActive, 
     ProfileImageUrl, LastSeenDate, CreateDate, UpdateDate)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$params = [$FirstName, $LastName, $Email, $PasswordHash, $Role, $Department, $IsActive,
           $ProfileImageUrl, $LastSeenDate, $createDate, $updateDate];

$stmt = sqlsrv_query($conn, $sql, $params);

if ($stmt) {
    $query = "SELECT SCOPE_IDENTITY() AS id";
    $result = sqlsrv_query($conn, $query);
    $id = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC)['id'];

    $payload = [
        "iat" => time(),
        "exp" => time() + 3600,
        "data" => [
            "id" => $id,
            "email" => $Email,
            "role" => $Role
        ]
    ];
    $jwt = JWT::encode($payload, $secretKey, 'HS256');

    echo json_encode(["message" => "User registered", "token" => $jwt]);
} else {
    echo json_encode(["error" => "Insert failed", "details" => sqlsrv_errors()]);
}
?>
