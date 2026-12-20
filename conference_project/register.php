<?php
require_once 'config/db.php';
require_once 'includes/auth.php';

$errors = [];

$login = '';
$fullName = '';
$phone = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verifyCsrfToken()) {
        $errors[] = 'Ошибка безопасности. Обновите страницу.';
    }

    $login = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';
    $fullName = trim($_POST['full_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if (!preg_match('/^[a-zA-Z0-9]{6,}$/', $login)) {
        $errors[] = 'Логин должен содержать минимум 6 латинских букв или цифр.';
    }

    if (strlen($password) < 8) {
        $errors[] = 'Пароль должен содержать минимум 8 символов.';
    }

    if (!preg_match('/^[А-Яа-яЁё]+(?:\s+[А-Яа-яЁё]+)*$/u', $fullName)) {
        $errors[] = 'Введите ФИО кириллицей.';
    }

    if (!preg_match('/^8\(\d{3}\)\d{3}-\d{2}-\d{2}$/', $phone)) {
        $errors[] = 'Телефон должен иметь формат 8(XXX)XXX-XX-XX.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Введите правильный email.';
    }

    if (empty($errors)) {

        $stmt = $pdo->prepare(
            "SELECT id FROM users WHERE login = ? OR email = ?"
        );
        $stmt->execute([$login, $email]);

        if ($stmt->fetch()) {
            $errors[] = 'Такой логин или email уже зарегистрирован.';
        }
    }

    if (empty($errors)) {

        $passwordHash = password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        $stmt = $pdo->prepare(
            "INSERT INTO users
            (login, password, full_name, phone, email)
            VALUES (?, ?, ?, ?, ?)"
        );

        $stmt->execute([
            $login,
            $passwordHash,
            $fullName,
            $phone,
            $email
        ]);

        header('Location: login.php?registered=1');
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация — Конференции.РФ</title>
    <link rel="stylesheet" href="assets/css/style.css?v=3">
</head>
<body>

<div class="auth-container">
    <div class="auth-card">

        <a href="index.php" class="logo">Конференции.РФ</a>

        <h1>Создание аккаунта</h1>
        <p class="subtitle">Зарегистрируйтесь для бронирования залов</p>

        <?php foreach ($errors as $error): ?>
            <div class="alert error">
                <?= escape($error) ?>
            </div>
        <?php endforeach; ?>

        <form method="POST">

            <input type="hidden" name="csrf_token"
                   value="<?= escape(generateCsrfToken()) ?>">

            <label>Логин</label>
            <input type="text" name="login"
                   value="<?= escape($login) ?>"
                   minlength="6" required>

            <label>Пароль</label>
            <input type="password" name="password"
                   minlength="8" required>

            <label>ФИО</label>
            <input type="text" name="full_name"
                   value="<?= escape($fullName) ?>" required>

            <label>Телефон</label>
            <input type="tel" name="phone"
                   placeholder="8(999)123-45-67"
                   value="<?= escape($phone) ?>" required>

            <label>Email</label>
            <input type="email" name="email"
                   value="<?= escape($email) ?>" required>

            <button type="submit" class="btn">
                Зарегистрироваться
            </button>

        </form>

        <p class="auth-link">
            Уже есть аккаунт?
            <a href="login.php">Войти</a>
        </p>

    </div>
</div>

<script src="assets/js/main.js?v=3"></script>
</body>
</html>