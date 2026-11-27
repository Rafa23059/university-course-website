<?php
$host = 'mysql';  
$db   = 'as1';         
$user = 'student';
$pass = 'student';

$dsn = "mysql:host=$host;port=3306;dbname=$db;charset=utf8mb4";  
$pdo = new PDO($dsn, $user, $pass, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
]);
?>