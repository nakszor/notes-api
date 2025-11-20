<?php
require __DIR__ . '/vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

$db_host = echo $_ENV['DB_HOST'];
$db_name = echo $_ENV['DB'];
$db_user = echo $_ENV['DB_USER'];
$db_password = echo $_ENV['DB_PASSWORD'];


$pdo = NEW PDO("mysql:dbname=$db_name;host=$db_host",$db_user,$db_password)