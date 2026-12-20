<?php
require_once 'config/db.php';
require_once 'includes/auth.php';

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Метод не поддерживается.');
}

if (!verifyCsrfToken()) {
    http_response_code(403);
    exit('Ошибка безопасности. Обновите страницу.');
}

$requestId = (int)($_POST['request_id'] ?? 0);
$status = $_POST['status'] ?? '';

$allowedStatuses = [
    'Новая',
    'Мероприятие назначено',
    'Завершено'
];

if ($requestId <= 0 ||
    !in_array($status, $allowedStatuses, true)) {
    http_response_code(400);
    exit('Некорректные данные.');
}

$stmt = $pdo->prepare(
    "UPDATE requests SET status = ? WHERE id = ?"
);

$stmt->execute([$status, $requestId]);

header('Location: admin.php?updated=1');
exit;