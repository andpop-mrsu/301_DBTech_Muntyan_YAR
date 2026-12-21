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

$stmt = $db->prepare(
    "SELECT * FROM work_schedule
     WHERE employee_id = ?
     ORDER BY work_date, start_time"
);

$stmt->execute([$id]);
$schedule = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>График работы</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>График работы мастера</h1>

<h2>
    <?= h($employee['last_name']) ?>
    <?= h($employee['first_name']) ?>
</h2>

<table>
    <tr>
        <th>Дата</th>
        <th>Начало работы</th>
        <th>Конец работы</th>
        <th>Действия</th>
    </tr>

    <?php foreach ($schedule as $row): ?>
        <tr>
            <td><?= h($row['work_date']) ?></td>
            <td><?= h($row['start_time']) ?></td>
            <td><?= h($row['end_time']) ?></td>
            <td>
                <a href="schedule_form.php?id=<?= $id ?>&amp;schedule_id=<?= $row['schedule_id'] ?>">
                    Редактировать
                </a>

                <a href="schedule_delete.php?id=<?= $id ?>&amp;schedule_id=<?= $row['schedule_id'] ?>">
                    Удалить
                </a>
            </td>
        </tr>
    <?php endforeach; ?>

    <?php if (empty($schedule)): ?>
        <tr>
            <td colspan="4">График работы отсутствует</td>
        </tr>
    <?php endif; ?>

</table>

<p>Всего рабочих смен: <?= count($schedule) ?></p>

<a href="schedule_form.php?id=<?= $id ?>">Добавить</a>
<a href="index.php">Назад</a>

</body>
</html>