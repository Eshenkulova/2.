<?php
$host = 'localhost';
$dbname = 'beauty_salon';
$username = 'root';
$password = '';

$link = mysqli_connect($host, $username, $password, $dbname);

if (!$link) {
    die('❌ Ошибка подключения: ' . mysqli_connect_error());
}

mysqli_set_charset($link, 'utf8mb4');
?>ы