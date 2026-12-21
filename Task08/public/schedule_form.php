<?php

require_once 'db.php';

$id = (int)($_GET['id'] ?? 0);
$schedule_id = (int)($_GET['schedule_id'] ?? 0);
$error = '';

$stmt = $db->prepare(
    "SELECT * FROM employees WHERE employee_id = ?"
);

$stmt->execute([$id]);
$employee = $stmt->fetch();

if (!$employee) {
    header('Location: index.php');
    exit;
}

$row = [
    'work_date' => date('Y-m-d'),
    'start_time' => '09:00',
    'end_time' => '18:00'
];

if ($schedule_id > 0) {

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
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $row['work_date'] = $_POST['work_date'];
    $row['start_time'] = $_POST['start_time'];
    $row['end_time'] = $_POST['end_time'];

    if ($row['end_time'] <= $row['start_time']) {
        $error = 'Время окончания должно быть позже времени начала.';
    } else {

        try {

            if ($schedule_id > 0) {

                $sql = "UPDATE work_schedule
                        SET work_date = ?,
                            start_time = ?,
                            end_time = ?
                        WHERE schedule_id = ?
                        AND employee_id = ?";

                $stmt = $db->prepare($sql);
                $stmt->execute([
                    $row['work_date'],
                    $row['start_time'],
                    $row['end_time'],
                    $schedule_id,
                    $id
                ]);

            } else {

                $sql = "INSERT INTO work_schedule
                        (employee_id, work_date,
                         start_time, end_time)
                        VALUES (?, ?, ?, ?)";

                $stmt = $db->prepare($sql);
                $stmt->execute([
                    $id,
                    $row['work_date'],
                    $row['start_time'],
                    $row['end_time']
                ]);
            }

            header("Location: schedule.php?id=$id");
            exit;

        } catch (PDOException $e) {

            $error = 'Не удалось сохранить смену. Проверьте данные: на эту дату уже может существовать запись.';
        }
    }
}

$title = $schedule_id > 0
    ? 'Редактирование смены'
    : 'Добавление смены';

?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title><?= h($title) ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1><?= h($title) ?></h1>

<h2>
    <?= h($employee['last_name']) ?>
    <?= h($employee['first_name']) ?>
</h2>

<?php if ($error !== ''): ?>
    <p class="error"><?= h($error) ?></p>
<?php endif; ?>

<form method="post">

    <label>Дата работы</label>
    <input type="date" name="work_date"
           value="<?= h($row['work_date']) ?>" required>

    <label>Время начала</label>
    <input type="time" name="start_time"
           value="<?= h($row['start_time']) ?>" required>

    <label>Время окончания</label>
    <input type="time" name="end_time"
           value="<?= h($row['end_time']) ?>" required>

    <button type="submit">Сохранить</button>
    <a href="schedule.php?id=<?= $id ?>">Отмена</a>

</form>

</body>
</html>
