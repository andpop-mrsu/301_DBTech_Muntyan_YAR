<?php

require_once 'db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $phone = trim($_POST['phone']);
    $hire_date = $_POST['hire_date'];
    $salary_percent = $_POST['salary_percent'];

    try {
        $sql = "INSERT INTO employees
                (first_name, last_name, phone,
                 hire_date, salary_percent)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = $db->prepare($sql);

        $stmt->execute([
            $first_name,
            $last_name,
            $phone,
            $hire_date,
            $salary_percent
        ]);

        header('Location: index.php');
        exit;

    } catch (PDOException $e) {
        $error = 'Не удалось добавить мастера. Проверьте данные и номер телефона.';
    }
}

?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Добавление мастера</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Добавление мастера</h1>

<?php if ($error !== ''): ?>
    <p class="error"><?= h($error) ?></p>
<?php endif; ?>

<form method="post">

    <label>Фамилия</label>
    <input type="text" name="last_name" required>

    <label>Имя</label>
    <input type="text" name="first_name" required>

    <label>Телефон</label>
    <input type="tel" name="phone" required>

    <label>Дата приёма на работу</label>
    <input type="date" name="hire_date" required>

    <label>Процент оплаты</label>
    <input type="number" name="salary_percent"
           min="0" max="100" step="0.1"
           value="30" required>

    <button type="submit">Добавить</button>
    <a href="index.php">Отмена</a>

</form>

</body>
</html>