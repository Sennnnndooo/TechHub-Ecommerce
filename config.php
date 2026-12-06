<?php
session_start();

$pdo = new PDO("mysql:host=localhost;dbname=ecommerce_db", "root", "root");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

?>