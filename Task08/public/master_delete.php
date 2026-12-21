<?php

require_once 'db.php';

$id = (int)($_GET['id'] ?? 0);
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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {
        $sql = "DELETE FROM employees
                WHERE employee_id = ?";

        $stmt = $db->prepare($sql);
        $stmt->execute([$id]);

        header('Location: index.php');
        exit;

    } catch (PDOException $e) {
        $error = 'Невозможно удалить мастера, если с ним связаны записи клиентов или выполненные работы.';
    }
}

?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Удаление мастера</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Удаление мастера</h1>

<?php if ($error !== ''): ?>
    <p class="error"><?= h($error) ?></p>
<?php endif; ?>

<form method="post">

    <p>Вы действительно хотите удалить мастера?</p>

    <p>
        <strong>
            <?= h($employee['last_name']) ?>
            <?= h($employee['first_name']) ?>
        </strong>
    </p>

    <p>Телефон: <?= h($employee['phone']) ?></p>

    <button type="submit" class="danger">Удалить</button>
    <a href="index.php">Отмена</a>

</form>

</body>
</html>