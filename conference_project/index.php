<?php
require_once 'includes/auth.php';
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Конференции.РФ — Главная</title>
    <link rel="stylesheet" href="assets/css/style.css?v=3">
</head>
<body>

<header class="header">
    <div class="container header-content">
        <a href="index.php" class="logo">Конференции.РФ</a>

        <nav>
            <?php if (isset($_SESSION['user_id'])): ?>
                <?php if ($_SESSION['role'] === 'admin'): ?>
                    <a href="admin.php">Админ-панель</a>
                <?php else: ?>
                    <a href="dashboard.php">Личный кабинет</a>
                <?php endif; ?>

                <a href="logout.php">Выйти</a>
            <?php else: ?>
                <a href="login.php">Войти</a>
                <a href="register.php" class="nav-button">Регистрация</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<main>
    <section class="hero">
        <div class="container hero-content">
            <div>
                <span class="eyebrow">Пространство для ваших идей</span>
                <h1>Проводите мероприятия в удобных залах</h1>
                <p>
                    Выбирайте помещение для конференций,
                    встреч и деловых мероприятий.
                </p>

                <?php if (!isset($_SESSION['user_id'])): ?>
                    <a href="register.php" class="btn">
                        Забронировать зал
                    </a>
                <?php else: ?>
                    <a href="dashboard.php" class="btn">
                        Перейти в кабинет
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <section class="container rooms-section">
        <h2>Наши помещения</h2>
        <p class="section-description">
            Выберите подходящее пространство для вашего мероприятия.
        </p>

        <div class="room-grid">

            <article class="room-card">
                <div class="room-visual room-large">
                    <span>01</span>
                </div>
                <div class="room-info">
                    <h3>Большой зал</h3>
                    <p>Просторная аудитория для крупных конференций.</p>
                    <span class="room-capacity">До 100 человек</span>
                </div>
            </article>

            <article class="room-card">
                <div class="room-visual room-coworking">
                    <span>02</span>
                </div>
                <div class="room-info">
                    <h3>Коворкинг</h3>
                    <p>Уютное пространство для командной работы.</p>
                    <span class="room-capacity">До 30 человек</span>
                </div>
            </article>

            <article class="room-card">
                <div class="room-visual room-small">
                    <span>03</span>
                </div>
                <div class="room-info">
                    <h3>Малый зал</h3>
                    <p>Компактный зал для небольших мероприятий.</p>
                    <span class="room-capacity">До 50 человек</span>
                </div>
            </article>

        </div>
    </section>
</main>

<footer class="footer">
    <div class="container">
        © 2027 Конференции.РФ
    </div>
</footer>

<script src="assets/js/main.js?v=3"></script>
</body>
</html>