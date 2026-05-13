<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = trim($_POST['full_name']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $login = trim($_POST['login']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Проверка существующего логина
    $stmt = $pdo->prepare("SELECT id FROM users WHERE login = ?");
    $stmt->execute([$login]);
    
    if ($stmt->fetch()) {
        $_SESSION['message'] = 'Этот логин уже занят!';
        $_SESSION['message_type'] = 'error';
        header('Location: index.php?page=register');
        exit;
    }

    // Создание пользователя
    $stmt = $pdo->prepare("INSERT INTO users (full_name, phone, email, login, password) VALUES (?, ?, ?, ?, ?)");
    
    if ($stmt->execute([$full_name, $phone, $email, $login, $password])) {
        $_SESSION['message'] = '🎉 Регистрация успешна! Теперь вы можете войти.';
        $_SESSION['message_type'] = 'success';
        header('Location: index.php?page=login');
    } else {
        $_SESSION['message'] = '❌ Ошибка при регистрации!';
        $_SESSION['message_type'] = 'error';
        header('Location: index.php?page=register');
    }
}
?>