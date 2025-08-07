<?php
require 'vendor/autoload.php';
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

$secretKey = "your_secret_key";

function verifyToken() {
    $headers = getallheaders();
    if (!isset($headers['Authorization'])) {
        http_response_code(401);
        echo json_encode(["error" => "Token missing"]);
        exit;
    }

    if (!preg_match('/Bearer\s(\S+)/', $headers['Authorization'], $matches)) {
        http_response_code(401);
        echo json_encode(["error" => "Invalid token format"]);
        exit;
    }

    try {
        return JWT::decode($matches[1], new Key($GLOBALS['secretKey'], 'HS256'))->data;
    } catch (Exception $e) {
        http_response_code(401);
        echo json_encode(["error" => "Invalid token", "message" => $e->getMessage()]);
        exit;
    }
}
?>
