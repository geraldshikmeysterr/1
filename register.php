<?php
session_start();
require_once __DIR__ . '/classes/User.php';

if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login     = trim($_POST['login'] ?? '');
    $password  = $_POST['password'] ?? '';
    $full_name = trim($_POST['full_name'] ?? '');
    $phone     = trim($_POST['phone'] ?? '');
    $email     = trim($_POST['email'] ?? '');

    // Валидация
    if (!preg_match('/^[a-zA-Z0-9]{6,}$/', $login)) {
        $errors['login'] = 'Только латиница и цифры, не менее 6 символов.';
    }
    if (strlen($password) < 8) {
        $errors['password'] = 'Пароль должен содержать не менее 8 символов.';
    }
    if (!preg_match('/^[А-ЯЁа-яё\s]+$/u', $full_name) || $full_name === '') {
        $errors['full_name'] = 'Только символы кириллицы и пробелы.';
    }
    if (!preg_match('/^8\(\d{3}\)\d{3}-\d{2}-\d{2}$/', $phone)) {
        $errors['phone'] = 'Формат: 8(XXX)XXX-XX-XX';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Введите корректный адрес электронной почты.';
    }

    if (empty($errors)) {
        $userObj = new User();
        if ($userObj->loginExists($login)) {
            $errors['login'] = 'Этот логин уже занят.';
        } elseif ($userObj->emailExists($email)) {
            $errors['email'] = 'Этот email уже зарегистрирован.';
        } else {
            $userObj->register($login, $password, $full_name, $phone, $email);
            $success = true;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Регистрация — Корочки.есть</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-light">
<div class="container d-flex justify-content-center align-items-center min-vh-100 py-4">
    <div class="card shadow p-4" style="width:100%;max-width:480px">
        <h4 class="text-center mb-4 fw-bold">Корочки.есть</h4>
        <h5 class="text-center mb-3">Регистрация</h5>

        <?php if ($success): ?>
            <div class="alert alert-success">
                Пользователь успешно создан! <a href="login.php">Войдите в систему</a>.
            </div>
        <?php else: ?>

        <form method="post" novalidate>
            <div class="mb-3">
                <label class="form-label">Логин <span class="text-danger">*</span></label>
                <input type="text" name="login"
                       class="form-control <?= isset($errors['login']) ? 'is-invalid' : '' ?>"
                       value="<?= htmlspecialchars($_POST['login'] ?? '') ?>" placeholder="Латиница и цифры, от 6 символов">
                <?php if (isset($errors['login'])): ?>
                    <div class="invalid-feedback"><?= $errors['login'] ?></div>
                <?php endif; ?>
            </div>

            <div class="mb-3">
                <label class="form-label">Пароль <span class="text-danger">*</span></label>
                <input type="password" name="password"
                       class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>"
                       placeholder="Не менее 8 символов">
                <?php if (isset($errors['password'])): ?>
                    <div class="invalid-feedback"><?= $errors['password'] ?></div>
                <?php endif; ?>
            </div>

            <div class="mb-3">
                <label class="form-label">ФИО <span class="text-danger">*</span></label>
                <input type="text" name="full_name"
                       class="form-control <?= isset($errors['full_name']) ? 'is-invalid' : '' ?>"
                       value="<?= htmlspecialchars($_POST['full_name'] ?? '') ?>" placeholder="Иванов Иван Иванович">
                <?php if (isset($errors['full_name'])): ?>
                    <div class="invalid-feedback"><?= $errors['full_name'] ?></div>
                <?php endif; ?>
            </div>

            <div class="mb-3">
                <label class="form-label">Телефон <span class="text-danger">*</span></label>
                <input type="text" name="phone"
                       class="form-control <?= isset($errors['phone']) ? 'is-invalid' : '' ?>"
                       value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>" placeholder="8(XXX)XXX-XX-XX">
                <?php if (isset($errors['phone'])): ?>
                    <div class="invalid-feedback"><?= $errors['phone'] ?></div>
                <?php endif; ?>
            </div>

            <div class="mb-3">
                <label class="form-label">Электронная почта <span class="text-danger">*</span></label>
                <input type="email" name="email"
                       class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" placeholder="example@mail.ru">
                <?php if (isset($errors['email'])): ?>
                    <div class="invalid-feedback"><?= $errors['email'] ?></div>
                <?php endif; ?>
            </div>

            <button type="submit" class="btn btn-primary w-100">Создать пользователя</button>
        </form>

        <?php endif; ?>

        <hr>
        <p class="text-center mb-0">
            Уже есть аккаунт?
            <a href="login.php">Войти</a>
        </p>
    </div>
</div>
</body>
</html>
