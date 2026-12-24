<?php
try{

$dsn = 'mysql:host=localhost;dbname=youshop';
$user = 'root';
$pass = '';
$pdo = new PDO($dsn, $user, $pass);
}

catch(PDOException $e){
 echo"error".$e->getMessage();
}
