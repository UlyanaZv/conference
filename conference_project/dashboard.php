<?php

require_once 'config/db.php';
require_once 'includes/auth.php';
require_once 'classes/Request.php';

requireLogin();

$requestModel = new Request($pdo);
$requests = $requestModel->getByUser(
    (int)$_SESSION['user_id']
);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Личный кабинет — Конференции.РФ</title>
    <link rel="stylesheet" href="assets/css/style.css?v=3">
</head>
<body>

<header class="header">
    <div class="container header-content">
        <a href="index.php" class="logo">Конференции.РФ</a>
        <nav>
            <a href="index.php">Главная</a>
            <a href="logout.php">Выйти</a>
        </nav>
    </div>
</header>

<main class="container page-container">

    <div class="page-heading">
        <div>
            <span class="eyebrow">Личный кабинет</span>
            <h1>Здравствуйте, <?= escape($_SESSION['full_name']) ?>!</h1>
            <p class="subtitle">Здесь находятся ваши заявки.</p>
        </div>

        <a href="create_request.php" class="btn">
            + Новая заявка
        </a>
    </div>

    <?php if (isset($_GET['created'])): ?>
        <div class="alert success">
            Заявка успешно отправлена администратору.
        </div>
    <?php endif; ?>

    <?php if (empty($requests)): ?>

        <div class="empty-state">
            <h2>У вас пока нет заявок</h2>
            <p>Создайте первую заявку на бронирование помещения.</p>
            <a href="create_request.php" class="btn">
                Забронировать зал
            </a>
        </div>

    <?php else: ?>

        <div class="request-list">

            <?php foreach ($requests as $request): ?>

                <article class="request-card">

                    <div class="request-top">
                        <div>
                            <span class="request-number">
                                Заявка №<?= (int)$request['id'] ?>
                            </span>

                            <h2><?= escape($request['room_name']) ?></h2>
                        </div>

                        <span class="status">
                            <?= escape($request['status']) ?>
                        </span>
                    </div>

                    <div class="request-details">
                        <p>
                            <strong>Дата:</strong>
                            <?= escape($request['start_date']) ?>
                        </p>

                        <p>
                            <strong>Оплата:</strong>
                            <?= escape($request['payment_method']) ?>
                        </p>
                    </div>

                    <?php if ($request['status'] === 'Завершено'): ?>

                        <?php if (!$request['review_id']): ?>
                            <a class="btn btn-small"
                               href="review.php?request_id=<?= (int)$request['id'] ?>">
                                Оставить отзыв
                            </a>
                        <?php else: ?>
                            <span class="review-done">
                                Вы уже оставили отзыв
                            </span>
                        <?php endif; ?>

                    <?php endif; ?>

                </article>

            <?php endforeach; ?>
            
        </div>

        <?php if (isset($_GET['reviewed'])): ?>
    <div class="alert success">
        Спасибо! Ваш отзыв успешно отправлен.
    </div>
<?php endif; ?>

    <?php endif; ?>

</main>

<script src="assets/js/main.js?v=3"></script>
</body>
</html>