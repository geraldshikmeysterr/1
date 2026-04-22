<?php
session_start();
if (!isset($_SESSION['is_admin'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/classes/Application.php';

$appObj = new Application();
$message = '';

// Смена статуса
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['app_id'], $_POST['status'])) {
    $allowedStatuses = ['Новая', 'Идет обучение', 'Обучение завершено'];
    $status = $_POST['status'];
    if (in_array($status, $allowedStatuses)) {
        $appObj->updateStatus((int)$_POST['app_id'], $status);
        $message = 'Статус заявки #' . (int)$_POST['app_id'] . ' обновлён.';
    }
}

$applications = $appObj->getAll();

$payLabels = ['cash' => 'Наличными', 'phone' => 'Переводом'];
$statusClass = [
    'Новая'              => 'badge bg-secondary',
    'Идет обучение'      => 'badge bg-primary',
    'Обучение завершено' => 'badge bg-success',
];
$statuses = ['Новая', 'Идет обучение', 'Обучение завершено'];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Панель администратора — Корочки.есть</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <span class="navbar-brand fw-bold">Корочки.есть — Администратор</span>
        <a href="logout.php" class="btn btn-outline-light btn-sm ms-auto">Выйти</a>
    </div>
</nav>

<div class="container mt-4">
    <h5 class="mb-3">Все заявки пользователей</h5>

    <?php if ($message): ?>
        <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <?php if (empty($applications)): ?>
        <div class="alert alert-info">Заявок пока нет.</div>
    <?php else: ?>
    <div class="table-responsive">
        <table class="table table-bordered table-hover bg-white">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Пользователь</th>
                    <th>ФИО</th>
                    <th>Телефон</th>
                    <th>Email</th>
                    <th>Курс</th>
                    <th>Дата начала</th>
                    <th>Оплата</th>
                    <th>Подана</th>
                    <th>Статус</th>
                    <th>Действие</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($applications as $app): ?>
                <tr>
                    <td><?= $app['id'] ?></td>
                    <td><?= htmlspecialchars($app['login']) ?></td>
                    <td><?= htmlspecialchars($app['full_name']) ?></td>
                    <td><?= htmlspecialchars($app['phone']) ?></td>
                    <td><?= htmlspecialchars($app['email']) ?></td>
                    <td><?= htmlspecialchars($app['course_name']) ?></td>
                    <td><?= htmlspecialchars($app['start_date']) ?></td>
                    <td><?= $payLabels[$app['payment_method']] ?></td>
                    <td><?= date('d.m.Y', strtotime($app['created_at'])) ?></td>
                    <td>
                        <span class="<?= $statusClass[$app['status']] ?>">
                            <?= htmlspecialchars($app['status']) ?>
                        </span>
                    </td>
                    <td>
                        <form method="post" class="d-flex gap-1">
                            <input type="hidden" name="app_id" value="<?= $app['id'] ?>">
                            <select name="status" class="form-select form-select-sm" style="min-width:160px">
                                <?php foreach ($statuses as $s): ?>
                                    <option value="<?= $s ?>" <?= $app['status'] === $s ? 'selected' : '' ?>>
                                        <?= $s ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <button type="submit" class="btn btn-sm btn-primary">Сохранить</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>
</body>
</html>
