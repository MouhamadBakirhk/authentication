<?php
include "conn.php";
include "auth.php";

verifyToken();

$sql = "SELECT Id, FirstName, LastName, Email, Role, Department, IsActive, ProfileImageUrl, LastSeenDate, CreateDate, UpdateDate FROM [user]";
$stmt = sqlsrv_query($conn, $sql);

$users = [];
while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
    $users[] = $row;
}

echo json_encode($users);
?>
