<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/classes/Application.php';

$appObj = new Application();
$reviewError = '';
$reviewSuccess = '';

// Отправка отзыва
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['review_text'], $_POST['application_id'])) {
    $review_text    = trim($_POST['review_text']);
    $application_id = (int)$_POST['application_id'];

    if ($review_text === '') {
        $reviewError = 'Текст отзыва не может быть пустым.';
    } else {
        $appObj->addReview($_SESSION['user_id'], $application_id, $review_text);
        $reviewSuccess = 'Отзыв успешно добавлен.';
    }
}

$applications = $appObj->getByUser($_SESSION['user_id']);

$payLabels = ['cash' => 'Наличными', 'phone' => 'Переводом по номеру телефона'];
$statusClass = [
    'Новая'              => 'badge bg-secondary',
    'Идет обучение'      => 'badge bg-primary',
    'Обучение завершено' => 'badge bg-success',
];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Мои заявки — Корочки.есть</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">Корочки.есть</a>
        <div class="ms-auto d-flex align-items-center gap-3">
            <span class="text-white"><?= htmlspecialchars($_SESSION['user_name']) ?></span>
            <a href="apply.php" class="btn btn-outline-light btn-sm">Подать заявку</a>
            <a href="logout.php" class="btn btn-outline-light btn-sm">Выйти</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">Мои заявки</h5>
        <a href="apply.php" class="btn btn-primary btn-sm">+ Новая заявка</a>
    </div>

    <?php if ($reviewError): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($reviewError) ?></div>
    <?php endif; ?>
    <?php if ($reviewSuccess): ?>
        <div class="alert alert-success"><?= htmlspecialchars($reviewSuccess) ?></div>
    <?php endif; ?>

    <?php if (empty($applications)): ?>
        <div class="alert alert-info">У вас пока нет заявок. <a href="apply.php">Подать заявку</a></div>
    <?php else: ?>
        <?php foreach ($applications as $app): ?>
        <div class="card mb-3 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h6 class="card-title mb-1"><?= htmlspecialchars($app['course_name']) ?></h6>
                        <small class="text-muted">
                            Начало: <?= htmlspecialchars($app['start_date']) ?> &nbsp;|&nbsp;
                            Оплата: <?= $payLabels[$app['payment_method']] ?> &nbsp;|&nbsp;
                            Подана: <?= date('d.m.Y', strtotime($app['created_at'])) ?>
                        </small>
                    </div>
                    <span class="<?= $statusClass[$app['status']] ?>">
                        <?= htmlspecialchars($app['status']) ?>
                    </span>
                </div>

                <!-- Отзыв -->
                <div class="mt-3">
                    <?php if ($app['review_text']): ?>
                        <p class="mb-0"><strong>Ваш отзыв:</strong> <?= htmlspecialchars($app['review_text']) ?></p>
                    <?php elseif ($app['status'] === 'Обучение завершено'): ?>
                        <button class="btn btn-outline-secondary btn-sm"
                                data-bs-toggle="collapse"
                                data-bs-target="#review-<?= $app['id'] ?>">
                            Оставить отзыв
                        </button>
                        <div class="collapse mt-2" id="review-<?= $app['id'] ?>">
                            <form method="post">
                                <input type="hidden" name="application_id" value="<?= $app['id'] ?>">
                                <textarea name="review_text" class="form-control mb-2" rows="3"
                                          placeholder="Напишите ваш отзыв о качестве образовательных услуг..."></textarea>
                                <button type="submit" class="btn btn-primary btn-sm">Отправить отзыв</button>
                            </form>
                        </div>
                    <?php else: ?>
                        <small class="text-muted">Отзыв доступен после завершения обучения.</small>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
