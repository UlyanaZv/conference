<?php
require_once 'config/db.php';
require_once 'includes/auth.php';
require_once 'classes/User.php';
$userModel = new User($pdo);

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verifyCsrfToken()) {
        $error = 'Ошибка безопасности. Обновите страницу.';
    } else {

       $login = trim($_POST['login'] ?? '');
       $password = $_POST['password'] ?? '';

       $user = $userModel->findByLogin($login);

        if ($user && password_verify($password, $user['password'])) {

            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['login'] = $user['login'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['full_name'] = $user['full_name'];

            if ($user['role'] === 'admin') {
                header('Location: admin.php');
            } else {
                header('Location: dashboard.php');
            }

            exit;

        } else {
            $error = 'Неверный логин или пароль.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вход — Конференции.РФ</title>
    <link rel="stylesheet" href="assets/css/style.css?v=3">
</head>
<body>

<div class="auth-container">
    <div class="auth-card">

        <a href="index.php" class="logo">Конференции.РФ</a>

        <h1>Добро пожаловать!</h1>
        <p class="subtitle">Войдите в личный кабинет</p>
        <?php if (isset($_GET['registered'])): ?>
            <div class="alert success">
                Регистрация прошла успешно. Войдите в аккаунт.
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert error">
                <?= escape($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <input type="hidden" name="csrf_token"
                   value="<?= escape(generateCsrfToken()) ?>">

            <label>Логин</label>
            <input type="text" name="login" required>

            <label>Пароль</label>
            <input type="password" name="password" required>

            <button type="submit" class="btn">
                Войти
            </button>

        </form>

        <p class="auth-link">
            Ещё не зарегистрированы?
            <a href="register.php">Регистрация</a>
        </p>

    </div>
</div>
<script src="assets/js/main.js?v=3"></script>
</body>
</html>