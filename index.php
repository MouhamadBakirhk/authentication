<?php
require 'vendor/autoload.php';
use Firebase\JWT\JWT ;
use Firebase\JWT\key ;

$sec_key='85olfi';
$payload = array(

'isd'=> 'localhost',
'aud'=>'localhost',
'username'=>'moudi',
'password'=> '123456'
);
$encode= JWT::encode($payload,$sec_key,'HS256') ;
//$decode= JWT::decode($encode,new key($sec_key,'HS256'));
//print_r($decode);

$header=apache_request_headers();
//var_dump($header);
if($header['Authorization']){
    $header=$header['Authorization'];
    $decode=JWT::decode($header,new key($sec_key,'HS256'));
}
echo $decode->username;

?>