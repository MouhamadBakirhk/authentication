<?php
include "conn.php";
include "auth.php";

verifyToken();

$data = json_decode(file_get_contents("php://input"), true);
$id = $data["id"] ?? null;

$sql = "DELETE FROM [user] WHERE Id = ?";
$stmt = sqlsrv_query($conn, $sql, [$id]);

if ($stmt) {
    echo json_encode(["message" => "User deleted successfully"]);
} else {
    echo json_encode(["error" => "Delete failed", "details" => sqlsrv_errors()]);
}
?>
