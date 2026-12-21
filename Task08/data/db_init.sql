
PRAGMA foreign_keys = ON;

BEGIN TRANSACTION;

DROP TABLE IF EXISTS work_orders;
DROP TABLE IF EXISTS appointments;
DROP TABLE IF EXISTS services;
DROP TABLE IF EXISTS service_categories;
DROP TABLE IF EXISTS car_categories;
DROP TABLE IF EXISTS wash_bays;
DROP TABLE IF EXISTS employees;

CREATE TABLE employees (
    employee_id INTEGER PRIMARY KEY,
    first_name TEXT NOT NULL,
    last_name TEXT NOT NULL,
    phone TEXT NOT NULL UNIQUE,
    hire_date TEXT NOT NULL,
    dismissal_date TEXT,
    salary_percent REAL NOT NULL DEFAULT 30
        CHECK (salary_percent BETWEEN 0 AND 100),
    is_active INTEGER NOT NULL DEFAULT 1
        CHECK (is_active IN (0, 1)),
    CHECK (
        (is_active = 1 AND dismissal_date IS NULL)
        OR
        (is_active = 0 AND dismissal_date IS NOT NULL)
    )
);

CREATE TABLE car_categories (
    category_id INTEGER PRIMARY KEY,
    category_name TEXT NOT NULL UNIQUE
);

CREATE TABLE service_categories (
    service_category_id INTEGER PRIMARY KEY,
    category_name TEXT NOT NULL UNIQUE
);

CREATE TABLE services (
    service_id INTEGER PRIMARY KEY,
    service_category_id INTEGER NOT NULL,
    car_category_id INTEGER NOT NULL,
    service_name TEXT NOT NULL,
    duration_minutes INTEGER NOT NULL
        CHECK (duration_minutes > 0),
    price REAL NOT NULL CHECK (price >= 0),
    is_active INTEGER NOT NULL DEFAULT 1
        CHECK (is_active IN (0, 1)),
    FOREIGN KEY (service_category_id)
        REFERENCES service_categories(service_category_id)
        ON DELETE RESTRICT,
    FOREIGN KEY (car_category_id)
        REFERENCES car_categories(category_id)
        ON DELETE RESTRICT,
    UNIQUE (service_category_id, car_category_id, service_name)
);

CREATE TABLE wash_bays (
    bay_id INTEGER PRIMARY KEY,
    bay_number INTEGER NOT NULL UNIQUE,
    description TEXT,
    is_active INTEGER NOT NULL DEFAULT 1
        CHECK (is_active IN (0, 1))
);

CREATE TABLE appointments (
    appointment_id INTEGER PRIMARY KEY,
    customer_name TEXT NOT NULL,
    customer_phone TEXT NOT NULL,
    car_number TEXT NOT NULL,
    service_id INTEGER NOT NULL,
    employee_id INTEGER NOT NULL,
    bay_id INTEGER NOT NULL,
    appointment_start TEXT NOT NULL,
    status TEXT NOT NULL DEFAULT 'scheduled'
        CHECK (status IN ('scheduled', 'completed', 'cancelled')),
    notes TEXT,
    FOREIGN KEY (service_id) REFERENCES services(service_id)
        ON DELETE RESTRICT,
    FOREIGN KEY (employee_id) REFERENCES employees(employee_id)
        ON DELETE RESTRICT,
    FOREIGN KEY (bay_id) REFERENCES wash_bays(bay_id)
        ON DELETE RESTRICT
);

CREATE TABLE work_orders (
    work_order_id INTEGER PRIMARY KEY,
    appointment_id INTEGER UNIQUE,
    employee_id INTEGER NOT NULL,
    service_id INTEGER NOT NULL,
    bay_id INTEGER NOT NULL,
    work_start TEXT NOT NULL,
    work_end TEXT NOT NULL,
    actual_price REAL NOT NULL CHECK (actual_price >= 0),
    payment_status TEXT NOT NULL DEFAULT 'paid'
        CHECK (payment_status IN ('paid', 'unpaid', 'refunded')),
    FOREIGN KEY (appointment_id) REFERENCES appointments(appointment_id)
        ON DELETE RESTRICT,
    FOREIGN KEY (employee_id) REFERENCES employees(employee_id)
        ON DELETE RESTRICT,
    FOREIGN KEY (service_id) REFERENCES services(service_id)
        ON DELETE RESTRICT,
    FOREIGN KEY (bay_id) REFERENCES wash_bays(bay_id)
        ON DELETE RESTRICT,
    CHECK (work_end > work_start)
);

-- ==========================================
-- EMPLOYEES
-- ==========================================

INSERT INTO employees
(employee_id, first_name, last_name, phone, hire_date, salary_percent)
VALUES
(1, 'Иван', 'Петров', '+79990000001', '2025-01-10', 30),
(2, 'Алексей', 'Сидоров', '+79990000002', '2025-02-15', 35),
(3, 'Мария', 'Иванова', '+79990000003', '2025-03-01', 25),
(4, 'Дмитрий', 'Козлов', '+79990000004', '2024-06-01', 32),
(5, 'Сергей', 'Волков', '+79990000005', '2025-04-10', 28),
(6, 'Андрей', 'Смирнов', '+79990000006', '2025-04-15', 33),
(7, 'Елена', 'Попова', '+79990000007', '2025-05-01', 27),
(8, 'Николай', 'Федоров', '+79990000008', '2025-05-12', 31),
(9, 'Ольга', 'Морозова', '+79990000009', '2025-06-01', 29),
(10, 'Павел', 'Новиков', '+79990000010', '2025-06-15', 34),
(11, 'Игорь', 'Лебедев', '+79990000011', '2024-02-01', 30),
(12, 'Татьяна', 'Соколова', '+79990000012', '2024-03-01', 26);

UPDATE employees
SET is_active = 0, dismissal_date = '2025-12-01'
WHERE employee_id IN (4, 11, 12);

-- ==========================================
-- CAR AND SERVICE CATEGORIES
-- ==========================================

INSERT INTO car_categories (category_id, category_name)
VALUES
(1, 'Легковой автомобиль'),
(2, 'Внедорожник'),
(3, 'Микроавтобус');

INSERT INTO service_categories (service_category_id, category_name)
VALUES
(1, 'Мойка'),
(2, 'Химчистка'),
(3, 'Полировка');

-- ==========================================
-- SERVICES
-- ==========================================

INSERT INTO services
(service_id, service_category_id, car_category_id,
 service_name, duration_minutes, price)
VALUES
(1, 1, 1, 'Комплексная мойка', 40, 1200),
(2, 1, 2, 'Комплексная мойка внедорожника', 50, 1500),
(3, 1, 3, 'Мойка микроавтобуса', 60, 1800),
(4, 2, 1, 'Химчистка салона', 180, 5000),
(5, 3, 1, 'Полировка кузова', 120, 4000),
(6, 2, 2, 'Химчистка внедорожника', 210, 6000);

-- ==========================================
-- WASH BAYS
-- ==========================================

INSERT INTO wash_bays (bay_id, bay_number, description)
VALUES
(1, 1, 'Основной моечный бокс'),
(2, 2, 'Бокс для комплексных работ'),
(3, 3, 'Бокс для химчистки и полировки');

-- ==========================================
-- APPOINTMENTS
-- ==========================================

INSERT INTO appointments
(appointment_id, customer_name, customer_phone, car_number,
 service_id, employee_id, bay_id, appointment_start, status)
VALUES
(1, 'Сергей Волков', '+79991110001', 'А123АА', 1, 1, 1, '2025-05-10 10:00:00', 'completed'),
(2, 'Анна Смирнова', '+79991110002', 'В456ВВ', 2, 2, 2, '2025-05-10 11:00:00', 'completed'),
(3, 'Павел Орлов', '+79991110003', 'С789СС', 4, 3, 3, '2025-05-11 12:00:00', 'completed'),
(4, 'Олег Егоров', '+79991110004', 'Е111ЕЕ', 3, 1, 1, '2025-05-12 09:00:00', 'scheduled'),
(5, 'Ирина Белова', '+79991110005', 'К222КК', 5, 2, 3, '2025-05-12 13:00:00', 'cancelled');

-- ==========================================
-- COMPLETED WORKS
-- ==========================================

INSERT INTO work_orders
(work_order_id, appointment_id, employee_id, service_id, bay_id,
 work_start, work_end, actual_price, payment_status)
VALUES
(1, 1, 1, 1, 1, '2025-05-10 10:00:00', '2025-05-10 10:40:00', 1200, 'paid'),
(2, 2, 2, 2, 2, '2025-05-10 11:00:00', '2025-05-10 11:50:00', 1500, 'paid'),
(3, 3, 3, 4, 3, '2025-05-11 12:00:00', '2025-05-11 15:00:00', 5000, 'paid'),
(4, NULL, 4, 1, 1, '2025-04-01 09:00:00', '2025-04-01 09:40:00', 1200, 'paid'),
(5, NULL, 5, 2, 2, '2025-05-13 09:00:00', '2025-05-13 09:50:00', 1500, 'paid'),
(6, NULL, 6, 3, 1, '2025-05-13 10:00:00', '2025-05-13 11:00:00', 1800, 'paid'),
(7, NULL, 7, 4, 3, '2025-05-13 11:00:00', '2025-05-13 14:00:00', 5000, 'paid'),
(8, NULL, 8, 5, 3, '2025-05-14 09:00:00', '2025-05-14 11:00:00', 4000, 'paid'),
(9, NULL, 9, 6, 2, '2025-05-14 10:00:00', '2025-05-14 13:30:00', 6000, 'paid'),
(10, NULL, 10, 1, 1, '2025-05-15 09:00:00', '2025-05-15 09:40:00', 1200, 'paid'),
(11, NULL, 11, 2, 2, '2024-10-01 09:00:00', '2024-10-01 09:50:00', 1500, 'paid'),
(12, NULL, 12, 4, 3, '2024-11-01 10:00:00', '2024-11-01 13:00:00', 5000, 'paid');

-- ==========================================
-- INDEXES
-- ==========================================

CREATE INDEX idx_appointments_start
    ON appointments(appointment_start);

CREATE INDEX idx_appointments_employee
    ON appointments(employee_id);

CREATE INDEX idx_appointments_bay
    ON appointments(bay_id);

CREATE INDEX idx_work_orders_employee
    ON work_orders(employee_id);

CREATE INDEX idx_work_orders_start
    ON work_orders(work_start);

-- ==========================================
-- APPOINTMENT CONFLICT CHECKS
-- ==========================================

CREATE TRIGGER check_appointment_insert
BEFORE INSERT ON appointments
WHEN NEW.status = 'scheduled'
BEGIN
    SELECT CASE
        WHEN EXISTS (
            SELECT 1
            FROM appointments a
            JOIN services old_s ON old_s.service_id = a.service_id
            JOIN services new_s ON new_s.service_id = NEW.service_id
            WHERE a.status = 'scheduled'
              AND (
                  a.bay_id = NEW.bay_id
                  OR a.employee_id = NEW.employee_id
              )
              AND datetime(NEW.appointment_start)
                    < datetime(a.appointment_start,
                               '+' || old_s.duration_minutes || ' minutes')
              AND datetime(a.appointment_start)
                    < datetime(NEW.appointment_start,
                               '+' || new_s.duration_minutes || ' minutes')
        )
        THEN RAISE(ABORT, 'Мастер или бокс уже занят в это время')
    END;
END;

CREATE TRIGGER check_appointment_update
BEFORE UPDATE OF appointment_start, service_id, employee_id, bay_id, status
ON appointments
WHEN NEW.status = 'scheduled'
BEGIN
    SELECT CASE
        WHEN EXISTS (
            SELECT 1
            FROM appointments a
            JOIN services old_s ON old_s.service_id = a.service_id
            JOIN services new_s ON new_s.service_id = NEW.service_id
            WHERE a.status = 'scheduled'
              AND a.appointment_id <> NEW.appointment_id
              AND (
                  a.bay_id = NEW.bay_id
                  OR a.employee_id = NEW.employee_id
              )
              AND datetime(NEW.appointment_start)
                    < datetime(a.appointment_start,
                               '+' || old_s.duration_minutes || ' minutes')
              AND datetime(a.appointment_start)
                    < datetime(NEW.appointment_start,
                               '+' || new_s.duration_minutes || ' minutes')
        )
        THEN RAISE(ABORT, 'Мастер или бокс уже занят в это время')
    END;
END;

COMMIT;
