<?php
session_start();

$host = "gateway01.ap-northeast-1.prod.aws.tidbcloud.com"; 
$port = "4000";
$dbname = "ecommerce_db";
$user = "3bas1anMYig1SVf.root"; 
$pass = "8J6nkMf5Cu1Py43H"; 

try {
    $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4;sslmode=VERIFY_IDENTITY";
    
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::MYSQL_ATTR_SSL_CA => true, 
        PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT => false,
    ];
    
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>