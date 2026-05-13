<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $login = trim($_POST['login']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE login = ?");
    $stmt->execute([$login]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_login'] = $user['login'];
        $_SESSION['user_full_name'] = $user['full_name'];
        $_SESSION['user_email'] = $user['email'];
        
        $_SESSION['message'] = '✅ Вход успешен!';
        $_SESSION['message_type'] = 'success';
        
        // Redirect based on user role
        $redirect_page = isAdmin() ? 'admin' : 'home';
        header('Location: index.php?page=' . $redirect_page);
    } else {
        $_SESSION['message'] = '❌ Неверный логин или пароль!';
        $_SESSION['message_type'] = 'error';
        header('Location: index.php?page=login');
    }
}
?>