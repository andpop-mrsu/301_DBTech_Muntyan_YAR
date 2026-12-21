<?php

require_once 'db.php';

$id = (int)($_GET['id'] ?? 0);
$schedule_id = (int)($_GET['schedule_id'] ?? 0);

$stmt = $db->prepare(
    "SELECT * FROM work_schedule
     WHERE schedule_id = ? AND employee_id = ?"
);

$stmt->execute([$schedule_id, $id]);
$row = $stmt->fetch();

if (!$row) {
    header("Location: schedule.php?id=$id");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $sql = "DELETE FROM work_schedule
            WHERE schedule_id = ?
            AND employee_id = ?";

    $stmt = $db->prepare($sql);
    $stmt->execute([$schedule_id, $id]);

    header("Location: schedule.php?id=$id");
    exit;
}

?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Удаление смены</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Удаление смены</h1>

<form method="post">

    <p>Вы действительно хотите удалить рабочую смену?</p>

    <p>Дата: <?= h($row['work_date']) ?></p>

    <p>
        Рабочее время:
        <?= h($row['start_time']) ?> —
        <?= h($row['end_time']) ?>
    </p>

    <button type="submit" class="danger">Удалить</button>
    <a href="schedule.php?id=<?= $id ?>">Отмена</a>

</form>

</body>
</html>
