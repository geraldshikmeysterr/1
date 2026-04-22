<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/classes/Application.php';

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $course_name    = trim($_POST['course_name'] ?? '');
    $start_date     = trim($_POST['start_date'] ?? '');
    $payment_method = $_POST['payment_method'] ?? '';

    if ($course_name === '') {
        $errors['course_name'] = 'Введите наименование курса.';
    }
    if ($start_date === '') {
        $errors['start_date'] = 'Укажите дату начала обучения.';
    }
    if (!in_array($payment_method, ['cash', 'phone'])) {
        $errors['payment_method'] = 'Выберите способ оплаты.';
    }

    if (empty($errors)) {
        $appObj = new Application();
        $appObj->create($_SESSION['user_id'], $course_name, $start_date, $payment_method);
        $success = true;
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Подать заявку — Корочки.есть</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">Корочки.есть</a>
        <div class="ms-auto d-flex align-items-center gap-3">
            <span class="text-white"><?= htmlspecialchars($_SESSION['user_name']) ?></span>
            <a href="dashboard.php" class="btn btn-outline-light btn-sm">Мои заявки</a>
            <a href="logout.php" class="btn btn-outline-light btn-sm">Выйти</a>
        </div>
    </div>
</nav>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow p-4">
                <h5 class="mb-4">Формирование заявки</h5>

                <?php if ($success): ?>
                    <div class="alert alert-success">
                        Заявка успешно отправлена на рассмотрение администратору!
                    </div>
                    <a href="dashboard.php" class="btn btn-primary">Перейти к моим заявкам</a>
                <?php else: ?>

                <form method="post" novalidate>
                    <div class="mb-3">
                        <label class="form-label">Наименование курса <span class="text-danger">*</span></label>
                        <input type="text" name="course_name"
                               class="form-control <?= isset($errors['course_name']) ? 'is-invalid' : '' ?>"
                               value="<?= htmlspecialchars($_POST['course_name'] ?? '') ?>">
                        <?php if (isset($errors['course_name'])): ?>
                            <div class="invalid-feedback"><?= $errors['course_name'] ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Желаемая дата начала обучения <span class="text-danger">*</span></label>
                        <input type="date" name="start_date"
                               class="form-control <?= isset($errors['start_date']) ? 'is-invalid' : '' ?>"
                               value="<?= htmlspecialchars($_POST['start_date'] ?? '') ?>">
                        <?php if (isset($errors['start_date'])): ?>
                            <div class="invalid-feedback"><?= $errors['start_date'] ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Способ оплаты <span class="text-danger">*</span></label>
                        <?php if (isset($errors['payment_method'])): ?>
                            <div class="text-danger small mb-1"><?= $errors['payment_method'] ?></div>
                        <?php endif; ?>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="payment_method"
                                   id="pay_cash" value="cash"
                                   <?= (($_POST['payment_method'] ?? '') === 'cash') ? 'checked' : '' ?>>
                            <label class="form-check-label" for="pay_cash">Наличными</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="payment_method"
                                   id="pay_phone" value="phone"
                                   <?= (($_POST['payment_method'] ?? '') === 'phone') ? 'checked' : '' ?>>
                            <label class="form-check-label" for="pay_phone">Переводом по номеру телефона</label>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Отправить</button>
                </form>

                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
</body>
</html>
