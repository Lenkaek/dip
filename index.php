<?php
require_once 'config.php';
require_once 'functions.php';

$stats = getStats($pdo);
// Default page based on user role
if (isset($_GET['page'])) {
    $current_page = $_GET['page'];
} else {
    $current_page = isAdmin() ? 'admin' : 'home';
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PetSearch - Найди своего питомца</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <!-- Animated Background -->
    <div class="background-animation"></div>
    <div class="floating-elements" id="floatingElements"></div>

    <div class="container">
        <!-- Header -->
        <div class="header">
            <div class="header-content">
                <div class="logo">
                    <div class="logo-icon">🐾</div>
                    <div class="logo-text">PetSearch</div>
                </div>
                <button class="theme-toggle" id="themeToggle" onclick="toggleTheme()">
                    <i class="fas fa-moon" id="themeIcon"></i>
                    <span id="themeText">Темная тема</span>
                </button>
                <div class="nav">
                    <?php if (!isLoggedIn()): ?>
                    <a href="?page=home" class="nav-btn <?= $current_page == 'home' ? 'active' : '' ?>">
                        <i class="fas fa-home"></i>Главная
                    </a>
                    <a href="?page=register" class="nav-btn <?= $current_page == 'register' ? 'active' : '' ?>">
                        <i class="fas fa-user-plus"></i>Регистрация
                    </a>
                    <a href="?page=login" class="nav-btn <?= $current_page == 'login' ? 'active' : '' ?>">
                        <i class="fas fa-sign-in-alt"></i>Вход
                    </a>
                    <?php elseif (isAdmin()): ?>
                    <a href="?page=admin" class="nav-btn <?= $current_page == 'admin' ? 'active' : '' ?>">
                        <i class="fas fa-cog"></i>Панель админа
                    </a>
                    <a href="logout.php" class="nav-btn">
                        <i class="fas fa-sign-out-alt"></i>Выйти
                    </a>
                    <?php else: ?>
                    <a href="?page=home" class="nav-btn <?= $current_page == 'home' ? 'active' : '' ?>">
                        <i class="fas fa-home"></i>Главная
                    </a>
                    <a href="?page=create-announcement" class="nav-btn <?= $current_page == 'create-announcement' ? 'active' : '' ?>">
                        <i class="fas fa-plus-circle"></i>Создать
                    </a>
                    <a href="?page=my-announcements" class="nav-btn <?= $current_page == 'my-announcements' ? 'active' : '' ?>">
                        <i class="fas fa-list"></i>Мои объявления
                    </a>
                    <a href="logout.php" class="nav-btn">
                        <i class="fas fa-sign-out-alt"></i>Выйти
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Sidebar -->
            <div class="sidebar">
                <?php if (isLoggedIn()): ?>
                    <?php if (!isAdmin()): ?>
                        <h3 style="margin-bottom: 20px; color: var(--dark);">Статистика</h3>
                    <?php endif; ?>
                    
                    <div class="user-info">
                        <div class="user-avatar">
                            <i class="fas fa-user"></i>
                        </div>
                        <h4><?= htmlspecialchars($_SESSION['user_full_name']) ?></h4>
                        <p><?= htmlspecialchars($_SESSION['user_email']) ?></p>
                        <a href="logout.php" class="btn btn-secondary" style="margin-top: 10px; display: block; text-decoration: none;">
                            <i class="fas fa-sign-out-alt"></i>Выйти
                        </a>
                    </div>
                    
                    <?php if (!isAdmin()): ?>
                    <div class="quick-actions">
                        <h4 class="quick-actions-title">Быстрые действия</h4>
                        <a href="?page=create-announcement" class="quick-action-btn">
                            <i class="fas fa-plus"></i>Новое объявление
                        </a>
                        <a href="?page=my-announcements" class="quick-action-btn">
                            <i class="fas fa-history"></i>Моя история
                        </a>
                    </div>
                    <?php endif; ?>
                <?php else: ?>
                <div class="sidebar-login-prompt">
                    <div class="sidebar-paw-icons">🐾🐾</div>
                    <p class="sidebar-login-text">Войдите в систему для доступа ко всем функциям</p>
                    <a href="?page=login" class="sidebar-login-btn">
                        <div class="btn">
                            <i class="fas fa-sign-in-alt"></i>Войти
                        </div>
                    </a>
                </div>
                
                <div class="quick-actions">
                    <h4 class="quick-actions-title">Быстрые действия</h4>
                    <a href="?page=login" class="quick-action-btn">
                        <i class="fas fa-plus"></i>Новое объявление
                    </a>
                    <a href="?page=login" class="quick-action-btn">
                        <i class="fas fa-history"></i>Моя история
                    </a>
                </div>
                <?php endif; ?>
            </div>

            <!-- Content Area -->
            <div class="content-area">
                <!-- Отображение сообщений -->
                <?php if (isset($_SESSION['message'])): ?>
                <div class="alert alert-<?= $_SESSION['message_type'] ?>">
                    <?= $_SESSION['message'] ?>
                </div>
                <?php 
                unset($_SESSION['message']);
                unset($_SESSION['message_type']);
                endif; ?>

                <!-- Home Page -->
                <?php if ($current_page == 'home'): ?>
                <div id="home" class="page active">
                    <h1 class="page-title">Найди своего питомца вместе с нами</h1>
                    <p class="page-subtitle">Сервис помощи в поиске пропавших домашних животных</p>
                    
                    <?php if (isLoggedIn()): ?>
                    <div class="user-info">
                        <div class="user-avatar">
                            <i class="fas fa-user"></i>
                        </div>
                        <h3>Добро пожаловать, <?= explode(' ', $_SESSION['user_full_name'])[0] ?>!</h3>
                        <p>Мы помогли найти вашего питомца</p>
                    </div>
                    <?php endif; ?>

                    <div style="text-align: center; margin: 40px 0;">
                        <div class="photo-frame">
                            <img src="k1.jpg" class="k1" width="350" alt="PetSearch">
                        </div>
                        <h2 style="margin-bottom: 20px;">Каждый питомец важен</h2>
                        <p style="color: var(--gray-dark); max-width: 600px; margin: 0 auto 30px;">
                            PetSearch объединяет людей в поиске пропавших домашних животных. 
                            Быстрое создание объявлений, моментальные уведомления и поддержка сообщества.
                        </p>
                        <a href="?page=create-announcement" class="btn pulse">
                            <i class="fas fa-paw"></i>Сообщить о пропаже
                        </a>
                    </div>

                    <!-- Новости и советы -->
                    <div class="news-section">
                        <h2 class="section-title">Новости и полезные советы</h2>
                        <div class="news-grid">
                            <!-- Новости остаются такими же -->
                            <div class="news-card bounce-in">
                                <div class="news-date">15 января 2024</div>
                                <h3>Как предотвратить побег питомца</h3>
                                <p>Советы по безопасности: микрочипирование, надежные ошейники и обучение командам.</p>
                                <div class="news-tags">
                                    <span class="news-tag">Советы</span>
                                    <span class="news-tag">Безопасность</span>
                                </div>
                            </div>
                            
                            <div class="news-card bounce-in">
                                <div class="news-date">12 января 2024</div>
                                <h3>Новый рекорд поисков</h3>
                                <p>В этом месяце мы помогли найти <?= $stats['found'] ?> питомцев! Спасибо нашему активному сообществу.</p>
                                <div class="news-tags">
                                    <span class="news-tag">Статистика</span>
                                    <span class="news-tag">Успехи</span>
                                </div>
                            </div>
                            
                            <div class="news-card bounce-in">
                                <div class="news-date">8 января 2024</div>
                                <h3>Зимние особенности поиска</h3>
                                <p>Что делать, если питомец потерялся зимой: особое внимание к укрытиям и следам на снегу.</p>
                                <div class="news-tags">
                                    <span class="news-tag">Сезонное</span>
                                    <span class="news-tag">Поиск</span>
                                </div>
                            </div>
                            
                            <div class="news-card bounce-in">
                                <div class="news-date">5 января 2024</div>
                                <h3>История успеха: Барсик дома!</h3>
                                <p>Кот Барсик пропавший 2 недели назад, найден живым и здоровым благодаря объявлению на нашем сервисе.</p>
                                <div class="news-tags">
                                    <span class="news-tag">Успех</span>
                                    <span class="news-tag">История</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Статистика -->
                    <div class="stats-grid">
                        <div class="stat-card">
                            <div class="stat-number"><?= $stats['total'] ?></div>
                            <div>Всего объявлений</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-number"><?= $stats['found'] ?></div>
                            <div>Найдено питомцев</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-number">89%</div>
                            <div>Успешных поисков</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-number">24/7</div>
                            <div>Поддержка</div>
                        </div>
                    </div>

                    <!-- Советы по поиску -->
                    <div class="tips-section">
                        <h2 class="section-title">Что делать, если питомец пропал?</h2>
                        <div class="tips-steps">
                            <div class="tip-step">
                                <div class="step-number">1</div>
                                <h4>Немедленно создайте объявление</h4>
                                <p>Чем раньше вы сообщите о пропаже, тем выше шансы на успешный поиск</p>
                            </div>
                            <div class="tip-step">
                                <div class="step-number">2</div>
                                <h4>Опросите соседей</h4>
                                <p>Расспросите людей в районе пропажи, покажите фотографии</p>
                            </div>
                            <div class="tip-step">
                                <div class="step-number">3</div>
                                <h4>Проверьте приюты</h4>
                                <p>Регулярно звоните в местные приюты для животных</p>
                            </div>
                            <div class="tip-step">
                                <div class="step-number">4</div>
                                <h4>Не теряйте надежду</h4>
                                <p>Многие питомцы возвращаются домой даже через несколько недель</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Register Page -->
                <?php elseif ($current_page == 'register'): ?>
                <div id="register" class="page active">
                    <h1 class="page-title">Присоединяйтесь к PetSearch</h1>
                    <p class="page-subtitle">Создайте аккаунт для поиска вашего питомца</p>
                    
                    <form action="register.php" method="POST">
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-user"></i>ФИО
                            </label>
                            <input type="text" class="form-input" name="full_name" placeholder="Иванов Иван Иванович" required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-phone"></i>Телефон
                            </label>
                            <input type="tel" class="form-input" name="phone" placeholder="+7 (999) 999-99-99" required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-envelope"></i>Email
                            </label>
                            <input type="email" class="form-input" name="email" placeholder="your@email.com" required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-user-circle"></i>Логин
                            </label>
                            <input type="text" class="form-input" name="login" placeholder="Придумайте логин" required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-lock"></i>Пароль
                            </label>
                            <input type="password" class="form-input" name="password" placeholder="Не менее 6 символов" required>
                        </div>
                        
                        <button type="submit" class="btn btn-block">
                            <i class="fas fa-user-plus"></i>Зарегистрироваться
                        </button>
                    </form>
                </div>

                <!-- Login Page -->
                <?php elseif ($current_page == 'login'): ?>
                <div id="login" class="page active">
                    <h1 class="page-title">Вход в систему</h1>
                    <p class="page-subtitle">Войдите в свой аккаунт PetSearch</p>
                    
                    <form action="login.php" method="POST">
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-user-circle"></i>Логин
                            </label>
                            <input type="text" class="form-input" name="login" placeholder="Введите ваш логин" required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-lock"></i>Пароль
                            </label>
                            <input type="password" class="form-input" name="password" placeholder="Введите ваш пароль" required>
                        </div>
                        
                        <button type="submit" class="btn btn-block">
                            <i class="fas fa-sign-in-alt"></i>Войти в систему
                        </button>
                    </form>
                </div>

                <!-- Create Announcement Page -->
                <?php elseif ($current_page == 'create-announcement'): ?>
                <div id="create-announcement" class="page active">
                    <h1 class="page-title">Сообщить о пропаже</h1>
                    <p class="page-subtitle">Заполните информацию о пропавшем питомце</p>
                    
                    <form action="create_announcement.php" method="POST" enctype="multipart/form-data">
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-paw"></i>Описание животного
                            </label>
                            <textarea class="form-input form-textarea" name="animal_description" 
                                      placeholder="Опишите породу, окрас, особые приметы, кличку, размеры..." required></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-map-marker-alt"></i>Место пропажи
                            </label>
                            <input type="text" class="form-input" name="location" placeholder="Улица, район, город" required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-calendar-alt"></i>Дата пропажи
                            </label>
                            <input type="date" class="form-input" name="date_lost" required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-camera"></i>Фотография (необязательно)
                            </label>
                            <input type="file" class="form-input" name="photo" accept="image/*">
                        </div>
                        
                        <button type="submit" class="btn btn-block">
                            <i class="fas fa-paper-plane"></i>Опубликовать объявление
                        </button>
                    </form>
                </div>

                <!-- My Announcements Page -->
                <?php elseif ($current_page == 'my-announcements'): ?>
                <div id="my-announcements" class="page active">
                    <h1 class="page-title">Мои объявления</h1>
                    <p class="page-subtitle">История ваших обращений</p>
                    
                    <?php
                    if (!isLoggedIn()) {
                        echo '<div class="alert">Для просмотра объявлений необходимо войти в систему.</div>';
                    } else {
                        $user_announcements = getAnnouncements($pdo, $_SESSION['user_id']);
                        
                        if (empty($user_announcements)) {
                            echo '<div class="alert">У вас пока нет объявлений.</div>';
                        } else {
                            foreach ($user_announcements as $ann) {
                                echo '
                                <div class="announcement-card bounce-in">
                                    <div class="status-badge status-'.$ann['status'].'">
                                        '.($ann['status'] == 'new' ? '🆕 Новое' : 
                                          ($ann['status'] == 'confirmed' ? '✅ Подтверждено' : '❌ Отклонено')).'
                                    </div>
                                    <p><strong>🐾 Описание:</strong> '.htmlspecialchars($ann['animal_description']).'</p>
                                    <p><strong>📍 Место:</strong> '.htmlspecialchars($ann['location']).'</p>
                                    <p><strong>📅 Дата пропажи:</strong> '.$ann['date_lost'].'</p>';
                                
                                if ($ann['photo']) {
                                    echo '<img src="assets/uploads/'.$ann['photo'].'" style="max-width: 200px; margin-top: 10px; border-radius: 8px; border: 3px solid var(--gray);">';
                                }
                                
                                echo '<div style="margin-top: 15px;">
                                        <a href="delete_announcement.php?id='.$ann['id'].'" class="admin-btn btn-error" onclick="return confirm(\'Вы уверены?\')">
                                            <i class="fas fa-trash"></i> Удалить
                                        </a>
                                    </div>
                                </div>';
                            }
                        }
                    }
                    ?>
                </div>

                <!-- Admin Page -->
                <?php elseif ($current_page == 'admin'): ?>
                <div id="admin" class="page active">
                    <h1 class="page-title">Панель администратора</h1>
                    <p class="page-subtitle">Модерация объявлений</p>
                    
                    <?php
                    if (!isAdmin()) {
                        echo '<div class="alert">Доступ только для администратора.</div>';
                    } else {
                        $all_announcements = getAnnouncements($pdo);
                        
                        if (empty($all_announcements)) {
                            echo '<div class="alert">Нет объявлений для модерации.</div>';
                        } else {
                            foreach ($all_announcements as $ann) {
                                echo '
                                <div class="announcement-card bounce-in">
                                    <div class="status-badge status-'.$ann['status'].'">
                                        '.($ann['status'] == 'new' ? '🆕 Новое' : 
                                          ($ann['status'] == 'confirmed' ? '✅ Подтверждено' : '❌ Отклонено')).'
                                    </div>
                                    <p><strong>👤 Владелец:</strong> '.htmlspecialchars($ann['user_full_name']).'</p>
                                    <p><strong>🐾 Описание животного:</strong> '.htmlspecialchars($ann['animal_description']).'</p>
                                    <p><strong>📍 Место пропажи:</strong> '.htmlspecialchars($ann['location']).'</p>
                                    <p><strong>📅 Дата пропажи:</strong> '.$ann['date_lost'].'</p>';
                                
                                if ($ann['photo']) {
                                    echo '<img src="assets/uploads/'.$ann['photo'].'" style="max-width: 200px; margin-top: 10px; border-radius: 8px; border: 3px solid var(--gray);">';
                                }
                                
                                if ($ann['status'] == 'new') {
                                    echo '
                                    <div class="admin-controls">
                                        <a href="update_status.php?id='.$ann['id'].'&status=confirmed" class="admin-btn btn-success">
                                            <i class="fas fa-check"></i> Подтвердить
                                        </a>
                                        <a href="update_status.php?id='.$ann['id'].'&status=rejected" class="admin-btn btn-error">
                                            <i class="fas fa-times"></i> Отклонить
                                        </a>
                                    </div>';
                                }
                                
                                echo '</div>';
                            }
                        }
                    }
                    ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        // Theme Management
        function toggleTheme() {
            const body = document.body;
            const isDark = body.classList.contains('dark-theme');
            
            if (isDark) {
                body.classList.remove('dark-theme');
                localStorage.setItem('theme', 'light');
                updateThemeIcon(false);
            } else {
                body.classList.add('dark-theme');
                localStorage.setItem('theme', 'dark');
                updateThemeIcon(true);
            }
        }
        
        function updateThemeIcon(isDark) {
            const icon = document.getElementById('themeIcon');
            const text = document.getElementById('themeText');
            
            if (isDark) {
                icon.className = 'fas fa-sun';
                text.textContent = 'Светлая тема';
            } else {
                icon.className = 'fas fa-moon';
                text.textContent = 'Темная тема';
            }
        }
        
        // Load saved theme
        function loadTheme() {
            const savedTheme = localStorage.getItem('theme');
            if (savedTheme === 'dark') {
                document.body.classList.add('dark-theme');
                updateThemeIcon(true);
            } else {
                updateThemeIcon(false);
            }
        }
        
        // Floating elements animation
        function initFloatingElements() {
            const container = document.getElementById('floatingElements');
            for (let i = 0; i < 15; i++) {
                const element = document.createElement('div');
                element.className = 'floating-element';
                element.style.width = Math.random() * 100 + 50 + 'px';
                element.style.height = element.style.width;
                element.style.left = Math.random() * 100 + 'vw';
                element.style.top = Math.random() * 100 + 'vh';
                element.style.animationDelay = Math.random() * 20 + 's';
                container.appendChild(element);
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            loadTheme();
            initFloatingElements();
        });
    </script>
</body>
</html>