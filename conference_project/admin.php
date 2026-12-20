<?php
require_once 'config/db.php';
require_once 'includes/auth.php';

requireAdmin();

$filter = $_GET['status'] ?? '';

$allowedStatuses = [
    '',
    'Новая',
    'Мероприятие назначено',
    'Завершено'
];

if (!in_array($filter, $allowedStatuses, true)) {
    $filter = '';
}

$sql = "
    SELECT
        requests.*,
        users.full_name,
        users.phone,
        users.email,
        rooms.name AS room_name,
        rooms.capacity
    FROM requests
    JOIN users ON requests.user_id = users.id
    JOIN rooms ON requests.room_id = rooms.id
";

if ($filter !== '') {
    $sql .= " WHERE requests.status = :status";
}

$sql .= " ORDER BY requests.created_at DESC";

$stmt = $pdo->prepare($sql);

if ($filter !== '') {
    $stmt->execute(['status' => $filter]);
} else {
    $stmt->execute();
}

$requests = $stmt->fetchAll();

$userCount = $pdo->query(
    "SELECT COUNT(*) FROM users WHERE role = 'user'"
)->fetchColumn();

$requestCount = $pdo->query(
    "SELECT COUNT(*) FROM requests"
)->fetchColumn();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Администрирование — Конференции.РФ</title>
    <link rel="stylesheet" href="assets/css/style.css?v=3">
</head>
<body>
    <?php if (isset($_GET['updated'])): ?>
    <div class="alert success">
        Статус заявки успешно изменён.
    </div>
<?php endif; ?>

<header class="header">
    <div class="container header-content">
        <a href="index.php" class="logo">Конференции.РФ</a>
        <nav>
            <span>Администратор</span>
            <a href="logout.php">Выйти</a>
        </nav>
    </div>
</header>

<main class="container page-container">

    <div class="page-heading">
        <div>
            <span class="eyebrow">Панель управления</span>
            <h1>Заявки пользователей</h1>
            <p class="subtitle">Управление бронированием помещений.</p>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <span>Всего заявок</span>
            <strong><?= (int)$requestCount ?></strong>
        </div>

        <div class="stat-card">
            <span>Пользователей</span>
            <strong><?= (int)$userCount ?></strong>
        </div>

        <div class="stat-card">
            <span>Показано заявок</span>
            <strong><?= count($requests) ?></strong>
        </div>
    </div>

    <form method="GET" class="filter-form">
        <label for="status">Фильтр по статусу</label>

        <select name="status" id="status">
            <option value="">Все заявки</option>

            <?php foreach (array_slice($allowedStatuses, 1) as $status): ?>
                <option value="<?= escape($status) ?>"
                    <?= $filter === $status ? 'selected' : '' ?>>
                    <?= escape($status) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit" class="btn btn-small">Применить</button>
        <a href="admin.php" class="text-link">Сбросить</a>
    </form>

    <?php if (empty($requests)): ?>

        <div class="empty-state">
            <h2>Заявок пока нет</h2>
            <p>Когда пользователи отправят заявки, они появятся здесь.</p>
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
                        <p><strong>ФИО:</strong>
                            <?= escape($request['full_name']) ?></p>

                        <p><strong>Телефон:</strong>
                            <?= escape($request['phone']) ?></p>

                        <p><strong>Email:</strong>
                            <?= escape($request['email']) ?></p>

                        <p><strong>Дата:</strong>
                            <?= escape($request['start_date']) ?></p>

                        <p><strong>Вместимость:</strong>
                            <?= (int)$request['capacity'] ?> человек</p>

                        <p><strong>Оплата:</strong>
                            <?= escape($request['payment_method']) ?></p>
                    </div>

                    <form action="update_status.php" method="POST"
                          class="status-form">

                        <input type="hidden" name="csrf_token"
                               value="<?= escape(generateCsrfToken()) ?>">

                        <input type="hidden" name="request_id"
                               value="<?= (int)$request['id'] ?>">

                        <label>Изменить статус</label>

                        <select name="status" required>
                            <option value="Новая"
                                <?= $request['status'] === 'Новая' ? 'selected' : '' ?>>
                                Новая
                            </option>

                            <option value="Мероприятие назначено"
                                <?= $request['status'] === 'Мероприятие назначено' ? 'selected' : '' ?>>
                                Мероприятие назначено
                            </option>

                            <option value="Завершено"
                                <?= $request['status'] === 'Завершено' ? 'selected' : '' ?>>
                                Завершено
                            </option>
                        </select>

                        <button type="submit" class="btn btn-small">
                            Сохранить статус
                        </button>
                    </form>

                </article>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

</main>
<script src="assets/js/main.js?v=3"></script>
</body>
</html>