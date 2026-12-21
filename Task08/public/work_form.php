<?php

require_once 'db.php';

$id = (int)($_GET['id'] ?? 0);
$work_id = (int)($_GET['work_id'] ?? 0);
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

$services = $db->query(
    "SELECT * FROM services ORDER BY service_name"
)->fetchAll();

$bays = $db->query(
    "SELECT * FROM wash_bays ORDER BY bay_number"
)->fetchAll();

$work = [
    'service_id' => '',
    'bay_id' => '',
    'work_start' => '',
    'work_end' => '',
    'actual_price' => '',
    'payment_status' => 'paid',
    'appointment_id' => null
];

if ($work_id > 0) {

    $stmt = $db->prepare(
        "SELECT * FROM work_orders
         WHERE work_order_id = ? AND employee_id = ?"
    );

    $stmt->execute([$work_id, $id]);
    $work = $stmt->fetch();

    if (!$work) {
        header("Location: works.php?id=$id");
        exit;
    }
}

$linked = $work['appointment_id'] !== null;

function sqlDateTime($value)
{
    $value = str_replace('T', ' ', $value);

    if (strlen($value) === 16) {
        $value .= ':00';
    }

    return $value;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!$linked) {
        $work['service_id'] = (int)$_POST['service_id'];
        $work['bay_id'] = (int)$_POST['bay_id'];
    }

    $work['work_start'] = sqlDateTime($_POST['work_start']);
    $work['work_end'] = sqlDateTime($_POST['work_end']);
    $work['actual_price'] = $_POST['actual_price'];
    $work['payment_status'] = $_POST['payment_status'];

    if ($work['work_end'] <= $work['work_start']) {

        $error = 'Время окончания должно быть позже времени начала.';

    } else {

        try {

            if ($work_id > 0) {

                $sql = "UPDATE work_orders
                        SET service_id = ?,
                            bay_id = ?,
                            work_start = ?,
                            work_end = ?,
                            actual_price = ?,
                            payment_status = ?
                        WHERE work_order_id = ?
                        AND employee_id = ?";

                $stmt = $db->prepare($sql);

                $stmt->execute([
                    $work['service_id'],
                    $work['bay_id'],
                    $work['work_start'],
                    $work['work_end'],
                    $work['actual_price'],
                    $work['payment_status'],
                    $work_id,
                    $id
                ]);

            } else {

                $sql = "INSERT INTO work_orders
                        (employee_id, service_id, bay_id,
                         work_start, work_end,
                         actual_price, payment_status)
                        VALUES (?, ?, ?, ?, ?, ?, ?)";

                $stmt = $db->prepare($sql);

                $stmt->execute([
                    $id,
                    $work['service_id'],
                    $work['bay_id'],
                    $work['work_start'],
                    $work['work_end'],
                    $work['actual_price'],
                    $work['payment_status']
                ]);
            }

            header("Location: works.php?id=$id");
            exit;

        } catch (PDOException $e) {

            $error = 'Не удалось сохранить работу. Проверьте введённые данные.';
        }
    }
}

$title = $work_id > 0
    ? 'Редактирование работы'
    : 'Добавление работы';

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

    <?php if ($linked): ?>
        <p>Работа связана с записью клиента. Услуга и бокс не изменяются.</p>
    <?php endif; ?>

    <label>Услуга</label>

    <select name="service_id" required
        <?= $linked ? 'disabled' : '' ?>>

        <?php foreach ($services as $service): ?>

            <option value="<?= $service['service_id'] ?>"
                <?= $service['service_id'] == $work['service_id']
                    ? 'selected' : '' ?>>

                <?= h($service['service_name']) ?>
                (<?= h($service['price']) ?> руб.)

            </option>

        <?php endforeach; ?>

    </select>

    <label>Моечный бокс</label>

    <select name="bay_id" required
        <?= $linked ? 'disabled' : '' ?>>

        <?php foreach ($bays as $bay): ?>

            <option value="<?= $bay['bay_id'] ?>"
                <?= $bay['bay_id'] == $work['bay_id']
                    ? 'selected' : '' ?>>

                Бокс №<?= h($bay['bay_number']) ?>

            </option>

        <?php endforeach; ?>

    </select>

    <label>Дата и время начала</label>

    <input type="datetime-local" name="work_start"
           value="<?= h(str_replace(' ', 'T', substr($work['work_start'], 0, 16))) ?>"
           required>

    <label>Дата и время окончания</label>

    <input type="datetime-local" name="work_end"
           value="<?= h(str_replace(' ', 'T', substr($work['work_end'], 0, 16))) ?>"
           required>

    <label>Стоимость работы, руб.</label>

    <input type="number" name="actual_price"
           min="0" step="0.01"
           value="<?= h($work['actual_price']) ?>" required>

    <label>Статус оплаты</label>

    <select name="payment_status">

        <option value="paid"
            <?= $work['payment_status'] === 'paid' ? 'selected' : '' ?>>
            Оплачено
        </option>

        <option value="unpaid"
            <?= $work['payment_status'] === 'unpaid' ? 'selected' : '' ?>>
            Не оплачено
        </option>

        <option value="refunded"
            <?= $work['payment_status'] === 'refunded' ? 'selected' : '' ?>>
            Возврат
        </option>

    </select>

    <button type="submit">Сохранить</button>
    <a href="works.php?id=<?= $id ?>">Отмена</a>

</form>

</body>
</html>