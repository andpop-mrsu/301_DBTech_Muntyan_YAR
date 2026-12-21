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

    $employee['first_name'] = trim($_POST['first_name']);
    $employee['last_name'] = trim($_POST['last_name']);
    $employee['phone'] = trim($_POST['phone']);
    $employee['hire_date'] = $_POST['hire_date'];
    $employee['salary_percent'] = $_POST['salary_percent'];

    try {
        $sql = "UPDATE employees
                SET first_name = ?,
                    last_name = ?,
                    phone = ?,
                    hire_date = ?,
                    salary_percent = ?
                WHERE employee_id = ?";

        $stmt = $db->prepare($sql);

        $stmt->execute([
            $employee['first_name'],
            $employee['last_name'],
            $employee['phone'],
            $employee['hire_date'],
            $employee['salary_percent'],
            $id
        ]);

        header('Location: index.php');
        exit;

    } catch (PDOException $e) {
        $error = 'Не удалось сохранить изменения. Проверьте введённые данные.';
    }
}

?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Редактирование мастера</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Редактирование мастера</h1>

<?php if ($error !== ''): ?>
    <p class="error"><?= h($error) ?></p>
<?php endif; ?>

<form method="post">

    <label>Фамилия</label>
    <input type="text" name="last_name"
           value="<?= h($employee['last_name']) ?>" required>

    <label>Имя</label>
    <input type="text" name="first_name"
           value="<?= h($employee['first_name']) ?>" required>

    <label>Телефон</label>
    <input type="tel" name="phone"
           value="<?= h($employee['phone']) ?>" required>

    <label>Дата приёма на работу</label>
    <input type="date" name="hire_date"
           value="<?= h($employee['hire_date']) ?>" required>

    <label>Процент оплаты</label>
    <input type="number" name="salary_percent"
           min="0" max="100" step="0.1"
           value="<?= h($employee['salary_percent']) ?>" required>

    <button type="submit">Сохранить</button>
    <a href="index.php">Отмена</a>

</form>

</body>
</html>