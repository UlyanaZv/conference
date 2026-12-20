<?php
require_once 'config/db.php';
require_once 'includes/auth.php';
require_once 'classes/Review.php';
$reviewModel = new Review($pdo);

requireLogin();

$errors = [];
$requestId = (int)($_GET['request_id'] ?? $_POST['request_id'] ?? 0);

$stmt = $pdo->prepare(
    "SELECT * FROM requests
     WHERE id = ? AND user_id = ? AND status = 'Завершено'"
);

$stmt->execute([$requestId, $_SESSION['user_id']]);
$request = $stmt->fetch();

if (!$request) {
    http_response_code(403);
    exit('Отзыв можно оставить только после завершения своего мероприятия.');
}

$stmt = $pdo->prepare(
    "SELECT id FROM reviews WHERE request_id = ?"
);
$stmt->execute([$requestId]);

if ($stmt->fetch()) {
    exit('Вы уже оставили отзыв на это мероприятие.');
}

$reviewText = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verifyCsrfToken()) {
        $errors[] = 'Ошибка безопасности. Обновите страницу.';
    }

    $reviewText = trim($_POST['review_text'] ?? '');

    if ($reviewText === '') {
        $errors[] = 'Напишите текст отзыва.';
    }

    if (mb_strlen($reviewText) > 2000) {
        $errors[] = 'Отзыв не должен превышать 2000 символов.';
    }

    if (empty($errors)) {
        try {
            $reviewModel->create(
                $requestId,
                (int)$_SESSION['user_id'],
                $reviewText
            );

            header('Location: dashboard.php?reviewed=1');
            exit;

        } catch (PDOException $e) {
            $errors[] = 'Не удалось сохранить отзыв. Возможно, он уже отправлен.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Отзыв — Конференции.РФ</title>
    <link rel="stylesheet" href="assets/css/style.css?v=3">
</head>
<body>

<main class="container page-container">
    <div class="form-card">
        <h1>Оставить отзыв</h1>
        <p class="subtitle">Расскажите о проведённом мероприятии.</p>

        <?php foreach ($errors as $error): ?>
            <div class="alert error"><?= escape($error) ?></div>
        <?php endforeach; ?>

        <form method="POST">
            <input type="hidden" name="csrf_token"
                   value="<?= escape(generateCsrfToken()) ?>">

            <input type="hidden" name="request_id"
                   value="<?= (int)$requestId ?>">

            <label>Ваш отзыв</label>
            <textarea name="review_text" rows="6"
                      maxlength="2000" required><?= escape($reviewText) ?></textarea>

            <button type="submit" class="btn">Отправить отзыв</button>
            <a href="dashboard.php" class="text-link">Вернуться в кабинет</a>
        </form>
    </div>
</main>

<script src="assets/js/main.js?v=3"></script>
</body>
</html>