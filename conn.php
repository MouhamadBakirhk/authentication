<?php

$servername = "localhost\SQLEXPRESS";

$connectionOptions = [
    "Database" => "UserMg",
    "Uid" => "Baqer",      
    "PWD" => "123456",         
    "CharacterSet" => "UTF-8" 
];
$conn =sqlsrv_connect($servername,$connectionOptions);

if ($conn== false){
    die (print_r(sqlsrv_errors(),true));
}else{
    echo "connection established";
}

?>