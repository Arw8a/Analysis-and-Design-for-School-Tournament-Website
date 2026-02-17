<?php 
$dsn="mysql:host=localhost;dbname=thor_db";
define('USER','root');
$password="";
try{
    $pdo=new PDO($dsn,USER,$password);
}catch(PDOException $e){
    echo $e->getMessage();
}


?>