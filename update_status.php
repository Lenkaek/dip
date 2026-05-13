<?php
require_once 'config.php';

if (!isAdmin()) {
    $_SESSION['message'] = 'Доступ запрещен!';
    $_SESSION['message_type'] = 'error';
    header('Location: index.php');
    exit;
}

if (isset($_GET['id']) && isset($_GET['status'])) {
    $id = (int)$_GET['id'];
    $status = $_GET['status'];
    
    $stmt = $pdo->prepare("UPDATE announcements SET status = ? WHERE id = ?");
    $stmt->execute([$status, $id]);
    
    $_SESSION['message'] = 'Статус объявления обновлен!';
    $_SESSION['message_type'] = 'success';
}

header('Location: index.php?page=admin');
exit;
?>