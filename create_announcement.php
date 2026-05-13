<?php
require_once 'config.php';

$upload_dir = 'assets/uploads';
if (!file_exists($upload_dir)) {
    mkdir($upload_dir, 0755, true);
}

if (!isLoggedIn()) {
    $_SESSION['message'] = '🔐 Для создания объявления необходимо войти в систему!';
    $_SESSION['message_type'] = 'error';
    header('Location: index.php?page=login');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $animal_description = trim($_POST['animal_description']);
    $location = trim($_POST['location']);
    $date_lost = $_POST['date_lost'];
    $photo_name = null;

    // Обработка загрузки фото
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
        $file_type = $_FILES['photo']['type'];
        
        if (in_array($file_type, $allowed_types)) {
            $photo_name = uniqid() . '_' . $_FILES['photo']['name'];
            move_uploaded_file($_FILES['photo']['tmp_name'], 'assets/uploads/' . $photo_name);
        }
    }

    $stmt = $pdo->prepare("INSERT INTO announcements (user_id, animal_description, location, date_lost, photo) VALUES (?, ?, ?, ?, ?)");
    
    if ($stmt->execute([$_SESSION['user_id'], $animal_description, $location, $date_lost, $photo_name])) {
        $_SESSION['message'] = '📢 Объявление успешно создано и отправлено на модерацию!';
        $_SESSION['message_type'] = 'success';
    } else {
        $_SESSION['message'] = '❌ Ошибка при создании объявления!';
        $_SESSION['message_type'] = 'error';
    }
}

header('Location: index.php?page=my-announcements');
exit;
?>