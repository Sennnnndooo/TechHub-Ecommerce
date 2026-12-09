<?php
$host = "gateway01.ap-northeast-1.prod.aws.tidbcloud.com"; 
$user = "3bas1anMYig1SVf.root"; 
$pass = "8J6nkMf5Cu1Py43H"; 
$db   = "ecommerce_db"; 
$port = 4000;

$conn = mysqli_init();
mysqli_ssl_set($conn, NULL, NULL, NULL, NULL, NULL);

mysqli_real_connect($conn, $host, $user, $pass, $db, $port, NULL, MYSQLI_CLIENT_SSL);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>