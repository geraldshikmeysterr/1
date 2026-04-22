<?php
session_start();
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/classes/User.php';

if (isset($_SESSION['user_id']) || isset($_SESSION['is_admin'])) {
    header('Location: ' . (isset($_SESSION['is_admin']) ? 'admin.php' : 'dashboard.php'));
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($login === '' || $password === '') {
        $error = 'Введите логин и пароль.';
    } elseif ($login === ADMIN_LOGIN && $password === ADMIN_PASSWORD) {
        $_SESSION['is_admin'] = true;
        header('Location: admin.php');
        exit;
    } else {
        $userObj = new User();
        $user = $userObj->findByLogin($login);
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            header('Location: dashboard.php');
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
    <title>Вход — Корочки.есть</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-light">
<div class="container d-flex justify-content-center align-items-center min-vh-100">
    <div class="card shadow p-4" style="width:100%;max-width:420px">
        <h4 class="text-center mb-4 fw-bold">Корочки.есть</h4>
        <h5 class="text-center mb-3">Вход в систему</h5>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="post" novalidate>
            <div class="mb-3">
                <label class="form-label">Логин</label>
                <input type="text" name="login" class="form-control"
                       value="<?= htmlspecialchars($_POST['login'] ?? '') ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Пароль</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Войти</button>
        </form>

        <hr>
        <p class="text-center mb-0">
            Ещё не зарегистрированы?
            <a href="register.php">Регистрация</a>
        </p>
    </div>
</div>
</body>
</html>
