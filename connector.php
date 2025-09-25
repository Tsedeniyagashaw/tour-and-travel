<?php
require_once __DIR__ . '/vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

$host = $_ENV['DB_HOST'];
$dbuser = $_ENV['DB_USER'];
$pw = $_ENV['DB_PASS'];
$dbname = $_ENV['DB_NAME'];

$dbcon = mysqli_connect($host, $dbuser, $pw, $dbname);

if (!$dbcon) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
