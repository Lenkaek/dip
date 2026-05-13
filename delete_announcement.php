<?php
require_once 'config.php';

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    
    // Проверяем, принадлежит ли объявление пользователю (или это админ)
    $stmt = $pdo->prepare("SELECT user_id FROM announcements WHERE id = ?");
    $stmt->execute([$id]);
    $announcement = $stmt->fetch();
    
    if ($announcement && ($announcement['user_id'] == $_SESSION['user_id'] || isAdmin())) {
        $stmt = $pdo->prepare("DELETE FROM announcements WHERE id = ?");
        $stmt->execute([$id]);
        
        $_SESSION['message'] = '🗑️ Объявление удалено';
        $_SESSION['message_type'] = 'success';
    }
}

header('Location: index.php?page=' . (isAdmin() ? 'admin' : 'my-announcements'));
exit;
?>