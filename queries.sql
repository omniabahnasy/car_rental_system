USE car_rental_db;

-- Register a new car and update its status
INSERT INTO cars (plate_id, model, year, color, category, daily_rate, status, office_id)
VALUES ('MNO-7891', 'Hyundai Elantra', 2025, 'Gray', 'Sedan', 1050.00, 'Active', 1);

UPDATE cars
SET status = 'Out of Service'
WHERE car_id = 3;

-- Create a new customer account
INSERT INTO customers (full_name, email, password_hash, phone, license_number, address)
VALUES ('Youssef New', 'youssef.new@example.com', 'hashed_pass_new', '01555009988', 'LIC-100099', 'Stanley, Alexandria');

-- Search for available cars by specifications and date range
SELECT
    cars.car_id,
    cars.plate_id,
    cars.model,
    cars.year,
    cars.color,
    cars.category,
    cars.daily_rate,
    offices.office_name
FROM cars
JOIN offices ON cars.office_id = offices.office_id
WHERE cars.status = 'Active'
  AND cars.category = 'Sedan'
  AND cars.daily_rate <= 1200.00
  AND cars.car_id NOT IN (
      SELECT reservations.car_id
      FROM reservations
      WHERE reservations.reservation_status IN ('Reserved', 'Picked Up')
        AND NOT (
            reservations.end_date < '2026-12-15'
            OR reservations.start_date > '2026-12-18'
        )
  );

-- Booking lifecycle (Reserve -> Pick up -> Return -> Payment)
INSERT INTO reservations (
    customer_id, car_id, pickup_office_id, return_office_id,
    start_date, end_date, pickup_date, return_date, reservation_status, total_amount
) VALUES (
    1, 1, 1, 1,
    '2026-12-15', '2026-12-18', NULL, NULL, 'Reserved', 2850.00
);

-- Pick up the car and update its status
UPDATE reservations
SET reservation_status = 'Picked Up',
    pickup_date = '2026-12-15 10:00:00'
WHERE reservation_id = LAST_INSERT_ID();

UPDATE cars
SET status = 'Rented'
WHERE car_id = 1;

-- Return the car and update its status
UPDATE reservations
SET reservation_status = 'Returned',
    return_date = '2026-12-18 10:00:00'
WHERE car_id = 1
  AND reservation_status = 'Picked Up';

UPDATE cars
SET status = 'Active',
    office_id = 1
WHERE car_id = 1;

-- Record a payment
INSERT INTO payments (reservation_id, payment_date, amount, payment_method, payment_status)
VALUES (1, '2026-12-15', 2850.00, 'Card', 'Paid');

-- Report 1: All reservations within a date range with car and customer details
SELECT
    reservations.reservation_id,
    reservations.start_date,
    reservations.end_date,
    reservations.reservation_status,
    reservations.total_amount,
    customers.customer_id,
    customers.full_name,
    customers.email,
    customers.phone,
    customers.license_number,
    customers.address,
    cars.car_id,
    cars.plate_id,
    cars.model,
    cars.year,
    cars.color,
    cars.category,
    cars.daily_rate
FROM reservations
JOIN customers ON reservations.customer_id = customers.customer_id
JOIN cars ON reservations.car_id = cars.car_id
WHERE reservations.start_date <= '2026-12-25'
  AND reservations.end_date >= '2026-12-01';

-- Report 2: Status of every car on a specific day
SELECT
    cars.car_id,
    cars.plate_id,
    cars.model,
    cars.year,
    cars.daily_rate,
    CASE
        WHEN cars.status = 'Out of Service' THEN 'Out of Service'
        WHEN EXISTS (
            SELECT 1
            FROM reservations
            WHERE reservations.car_id = cars.car_id
              AND reservations.reservation_status IN ('Reserved', 'Picked Up')
              AND '2026-12-14' BETWEEN reservations.start_date AND reservations.end_date
        ) THEN 'Rented / Reserved on this day'
        ELSE 'Active / Available'
    END AS status_on_specific_day
FROM cars;

-- Report 3: All reservations for a specific customer with details, car model, and plate number
SELECT
    customers.customer_id,
    customers.full_name,
    customers.email,
    customers.phone,
    customers.license_number,
    customers.address,
    reservations.reservation_id,
    reservations.start_date,
    reservations.end_date,
    reservations.reservation_status,
    reservations.total_amount,
    cars.model,
    cars.plate_id
FROM customers
JOIN reservations ON customers.customer_id = reservations.customer_id
JOIN cars ON reservations.car_id = cars.car_id
WHERE customers.customer_id = 1;

-- Report 4: Daily payments within a date range
SELECT
    payments.payment_date,
    COUNT(payments.payment_id) AS payments_count,
    SUM(payments.amount) AS total_daily_payments
FROM payments
WHERE payments.payment_status = 'Paid'
  AND payments.payment_date BETWEEN '2026-12-01' AND '2026-12-31'
GROUP BY payments.payment_date
ORDER BY payments.payment_date;