<?php

require_once 'db.php';

$sql = "SELECT * FROM employees
        WHERE is_active = :active
        ORDER BY last_name, first_name";

$stmt = $db->prepare($sql);
$stmt->execute(['active' => 1]);

$employees = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Автомойка — Мастера</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Список мастеров автомойки</h1>

<table>
    <thead>
        <tr>
            <th>Фамилия</th>
            <th>Имя</th>
            <th>Телефон</th>
            <th>Дата приёма</th>
            <th>Процент оплаты</th>
            <th>Действия</th>
        </tr>
    </thead>
    <tbody>

    <?php foreach ($employees as $employee): ?>
        <tr>
            <td><?= h($employee['last_name']) ?></td>
            <td><?= h($employee['first_name']) ?></td>
            <td><?= h($employee['phone']) ?></td>
            <td><?= h($employee['hire_date']) ?></td>
            <td><?= h($employee['salary_percent']) ?>%</td>
            <td>
                <a href="master_edit.php?id=<?= $employee['employee_id'] ?>">
                    Редактировать
                </a>

                <a href="master_delete.php?id=<?= $employee['employee_id'] ?>">
                    Удалить
                </a>

                <a href="schedule.php?id=<?= $employee['employee_id'] ?>">
                    График
                </a>

                <a href="works.php?id=<?= $employee['employee_id'] ?>">
                    Выполненные работы
                </a>
            </td>
        </tr>
    <?php endforeach; ?>

    </tbody>
</table>

<p>Всего мастеров: <?= count($employees) ?></p>

<a href="master_add.php">Добавить</a>

</body>
</html>