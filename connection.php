<?php

$dns ="mysql:host=localhost;dbname=task";
$user = "root";
$pass = "";
$option = array(
    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"
);
try{

    $connect = new PDO($dns,$user,$pass);
    $connect -> setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
}catch(PDOException $e){
    echo "Failed to connect" . $e->getMessage();
}

?>