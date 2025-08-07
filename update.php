<?php
include "conn.php";
include "auth.php";

verifyToken();

$data = json_decode(file_get_contents("php://input"), true);

$id             = $data["id"] ?? null;
$FirstName      = $data["FirstName"] ?? null;
$LastName       = $data["LastName"] ?? null;
$Email          = $data["Email"] ?? null;
$Role           = $data["Role"] ?? null;
$Department     = $data["Department"] ?? null;
$IsActive       = $data["isActive"] ?? 1;
$ProfileImageUrl= $data["profile"] ?? null;
$LastSeenDate   = $data["lastSeen"] ?? null;
$updateDate     = date("Y-m-d H:i:s");

$sql = "UPDATE [user] SET 
            FirstName = ?, LastName = ?, Email = ?, Role = ?, Department = ?, 
            IsActive = ?, ProfileImageUrl = ?, LastSeenDate = ?, UpdateDate = ?
        WHERE Id = ?";

$params = [$FirstName, $LastName, $Email, $Role, $Department,
           $IsActive, $ProfileImageUrl, $LastSeenDate, $updateDate, $id];

$stmt = sqlsrv_query($conn, $sql, $params);

if ($stmt) {
    echo json_encode(["message" => "User updated successfully"]);
} else {
    echo json_encode(["error" => "Update failed", "details" => sqlsrv_errors()]);
}
?>
