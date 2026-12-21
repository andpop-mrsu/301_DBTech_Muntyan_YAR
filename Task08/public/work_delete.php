<?php

require_once 'db.php';

$id = (int)($_GET['id'] ?? 0);
$work_id = (int)($_GET['work_id'] ?? 0);

$sql = "SELECT w.*, s.service_name
        FROM work_orders w
        JOIN services s ON w.service_id = s.service_id
        WHERE w.work_order_id = ?
        AND w.employee_id = ?";

$stmt = $db->prepare($sql);
$stmt->execute([$work_id, $id]);

$work = $stmt->fetch();

if (!$work) {
    header("Location: works.php?id=$id");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $sql = "DELETE FROM work_orders
            WHERE work_order_id = ?
            AND employee_id = ?";

    $stmt = $db->prepare($sql);
    $stmt->execute([$work_id, $id]);

    header("Location: works.php?id=$id");
    exit;
}

?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Удаление работы</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Удаление выполненной работы</h1>

<form method="post">

    <p>Вы действительно хотите удалить выполненную работу?</p>

    <p>Услуга: <?= h($work['service_name']) ?></p>

    <p>Дата: <?= h($work['work_start']) ?></p>

    <p>Стоимость: <?= h($work['actual_price']) ?> руб.</p>

    <button type="submit" class="danger">Удалить</button>
    <a href="works.php?id=<?= $id ?>">Отмена</a>

</form>

</body>
</html>