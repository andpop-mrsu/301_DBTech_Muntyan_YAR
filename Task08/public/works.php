<?php

require_once 'db.php';

$id = (int)($_GET['id'] ?? 0);

$stmt = $db->prepare(
    "SELECT * FROM employees WHERE employee_id = ?"
);
$stmt->execute([$id]);

$employee = $stmt->fetch();

if (!$employee) {
    header('Location: index.php');
    exit;
}

$sql = "SELECT w.*, s.service_name, b.bay_number
        FROM work_orders w
        JOIN services s ON w.service_id = s.service_id
        JOIN wash_bays b ON w.bay_id = b.bay_id
        WHERE w.employee_id = ?
        ORDER BY w.work_start DESC";

$stmt = $db->prepare($sql);
$stmt->execute([$id]);

$works = $stmt->fetchAll();

$statuses = [
    'paid' => 'Оплачено',
    'unpaid' => 'Не оплачено',
    'refunded' => 'Возврат'
];

$total = 0;

?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Выполненные работы</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Выполненные работы</h1>

<h2>
    <?= h($employee['last_name']) ?>
    <?= h($employee['first_name']) ?>
</h2>

<table>
    <tr>
        <th>Услуга</th>
        <th>Начало работы</th>
        <th>Окончание работы</th>
        <th>Бокс</th>
        <th>Стоимость</th>
        <th>Статус оплаты</th>
        <th>Действия</th>
    </tr>

    <?php foreach ($works as $work): ?>

        <?php $total += $work['actual_price']; ?>

        <tr>
            <td><?= h($work['service_name']) ?></td>
            <td><?= h($work['work_start']) ?></td>
            <td><?= h($work['work_end']) ?></td>
            <td><?= h($work['bay_number']) ?></td>
            <td><?= h($work['actual_price']) ?> руб.</td>
            <td><?= h($statuses[$work['payment_status']]) ?></td>
            <td>
                <a href="work_form.php?id=<?= $id ?>&amp;work_id=<?= $work['work_order_id'] ?>">
                    Редактировать
                </a>

                <a href="work_delete.php?id=<?= $id ?>&amp;work_id=<?= $work['work_order_id'] ?>">
                    Удалить
                </a>
            </td>
        </tr>

    <?php endforeach; ?>

    <?php if (empty($works)): ?>
        <tr>
            <td colspan="7">Выполненные работы отсутствуют</td>
        </tr>
    <?php endif; ?>

</table>

<p>Количество работ: <?= count($works) ?></p>
<p>Общая стоимость работ: <?= h($total) ?> руб.</p>

<a href="work_form.php?id=<?= $id ?>">Добавить</a>
<a href="index.php">Назад</a>

</body>
</html>