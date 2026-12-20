<?php
require_once 'config/db.php';
require_once 'includes/auth.php';
require_once 'classes/Request.php';
$requestModel = new Request($pdo);

requireLogin();

$errors = [];

$stmt = $pdo->query("SELECT * FROM rooms ORDER BY name");
$rooms = $stmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verifyCsrfToken()) {
        $errors[] = 'Ошибка безопасности. Обновите страницу.';
    }

    $roomId = (int)($_POST['room_id'] ?? 0);
    $startDate = $_POST['start_date'] ?? '';
    $paymentMethod = $_POST['payment_method'] ?? '';

    if ($roomId <= 0) {
        $errors[] = 'Выберите помещение.';
    }

    $date = DateTime::createFromFormat('Y-m-d', $startDate);

    if (!$date || $date->format('Y-m-d') !== $startDate) {
        $errors[] = 'Укажите корректную дату.';
    } elseif ($startDate < date('Y-m-d')) {
        $errors[] = 'Нельзя выбрать прошедшую дату.';
    }

    $allowedPayments = ['При посещении', 'СБП'];

    if (!in_array($paymentMethod, $allowedPayments, true)) {
        $errors[] = 'Выберите способ оплаты.';
    }

    $roomStmt = $pdo->prepare(
        "SELECT id FROM rooms WHERE id = ?"
    );
    $roomStmt->execute([$roomId]);

    if (!$roomStmt->fetch()) {
        $errors[] = 'Выбранное помещение не найдено.';
    }

    if (empty($errors)) {

        $check = $pdo->prepare(
            "SELECT COUNT(*) FROM requests
             WHERE room_id = ?
             AND start_date = ?
             AND status != 'Завершено'"
        );

        $check->execute([$roomId, $startDate]);

        if ($check->fetchColumn() > 0) {
            $errors[] = 'На эту дату помещение уже занято.';
        }
    }

    if (empty($errors)) {

        $requestModel->create(
            (int)$_SESSION['user_id'],
            $roomId,
            $startDate,
            $paymentMethod
        );
        header('Location: dashboard.php?created=1');
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Новая заявка — Конференции.РФ</title>
    <link rel="stylesheet" href="assets/css/style.css?v=3">
</head>
<body>

<header class="header">
    <div class="container header-content">
        <a href="index.php" class="logo">Конференции.РФ</a>
        <a href="dashboard.php">Назад в кабинет</a>
    </div>
</header>

<main class="container page-container">

    <div class="form-card">
        <h1>Бронирование помещения</h1>
        <p class="subtitle">Заполните данные мероприятия</p>

        <?php foreach ($errors as $error): ?>
            <div class="alert error">
                <?= escape($error) ?>
            </div>
        <?php endforeach; ?>

        <form method="POST">

            <input type="hidden" name="csrf_token"
                   value="<?= escape(generateCsrfToken()) ?>">

            <label>Выберите помещение</label>

            <select name="room_id" required>
                <option value="">Выберите зал</option>

                <?php foreach ($rooms as $room): ?>
                    <option value="<?= (int)$room['id'] ?>"
                        <?= isset($roomId) && $roomId === (int)$room['id']
                            ? 'selected' : '' ?>>
                        <?= escape($room['name']) ?>
                        — <?= (int)$room['capacity'] ?> человек
                    </option>
                <?php endforeach; ?>
            </select>

            <label>Дата конференции</label>

            <input type="date"
                   name="start_date"
                   min="<?= date('Y-m-d') ?>"
                   value="<?= escape($startDate ?? '') ?>"
                   required>

            <label>Способ оплаты</label>

            <select name="payment_method" required>
                <option value="">Выберите способ оплаты</option>
                <option value="При посещении">При посещении</option>
                <option value="СБП">Переводом по СБП</option>
            </select>

            <button type="submit" class="btn">
                Отправить заявку
            </button>

        </form>
    </div>

</main>

<script src="assets/js/main.js?v=3"></script>
</body>
</html>