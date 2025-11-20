<?php
// db.php
$dsn  = 'mysql:host=localhost;dbname=cu56646_yuka;charset=utf8mb4';
$user = 'cu56646_yuka';   // это твой логин MySQL
$pass = '89267526012Max'; // тот, что в панели хостинга

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    die('Ошибка подключения к БД: ' . htmlspecialchars($e->getMessage()));
}