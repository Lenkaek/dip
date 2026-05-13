<?php
session_start();

$host = 'localhost';
$dbname = 'petsearch';
$username = 'root'; // измените на вашего пользователя
$password = ''; // измените на ваш пароль

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Ошибка подключения: " . $e->getMessage());
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['user_login']) && $_SESSION['user_login'] === 'admin';
}

function redirect($url) {
    header("Location: $url");
    exit;
}
?>