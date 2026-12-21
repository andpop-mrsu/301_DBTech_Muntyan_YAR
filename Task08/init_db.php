<?php

$path = __DIR__ . '/data/database.db';

if (file_exists($path)) {
    exit("Database already exists.\n");
}

$db = new PDO('sqlite:' . $path);
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$sql = file_get_contents(__DIR__ . '/data/db_init.sql');
$db->exec($sql);

$db->exec("
    CREATE TABLE work_schedule (
        schedule_id INTEGER PRIMARY KEY,
        employee_id INTEGER NOT NULL,
        work_date TEXT NOT NULL,
        start_time TEXT NOT NULL,
        end_time TEXT NOT NULL,
        FOREIGN KEY (employee_id)
            REFERENCES employees(employee_id)
            ON DELETE CASCADE,
        CHECK (end_time > start_time),
        UNIQUE (employee_id, work_date)
    )
");

$db->exec("
    INSERT INTO work_schedule
        (employee_id, work_date, start_time, end_time)
    SELECT employee_id, '2025-05-19', '09:00', '18:00'
    FROM employees
    WHERE is_active = 1
");

print_r($db->query("
    SELECT name FROM sqlite_master
    WHERE type = 'table'
")->fetchAll(PDO::FETCH_COLUMN));