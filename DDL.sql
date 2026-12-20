CREATE DATABASE IF NOT EXISTS car_rental_db;
USE car_rental_db;

CREATE TABLE offices (
    office_id INT PRIMARY KEY AUTO_INCREMENT,
    office_name VARCHAR(100) NOT NULL,
    city VARCHAR(100) NOT NULL,
    address VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NOT NULL
);

CREATE TABLE cars (
    car_id INT PRIMARY KEY AUTO_INCREMENT,
    plate_id VARCHAR(20) NOT NULL UNIQUE,
    model VARCHAR(100) NOT NULL,
    year INT NOT NULL,
    color VARCHAR(50) NOT NULL,
    category VARCHAR(50) NOT NULL,
    daily_rate DECIMAL(10, 2) NOT NULL,
    status ENUM('Active', 'Rented', 'Out of Service') NOT NULL DEFAULT 'Active',
    office_id INT NOT NULL,
    CONSTRAINT fk_cars_offices FOREIGN KEY (office_id) REFERENCES offices(office_id)
);

CREATE TABLE customers (
    customer_id INT PRIMARY KEY AUTO_INCREMENT,
    full_name VARCHAR(120) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    license_number VARCHAR(50) NOT NULL UNIQUE,
    address VARCHAR(255) NOT NULL
);

CREATE TABLE reservations (
    reservation_id INT PRIMARY KEY AUTO_INCREMENT,
    customer_id INT NOT NULL,
    car_id INT NOT NULL,
    pickup_office_id INT NOT NULL,
    return_office_id INT NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    pickup_date DATETIME NULL,
    return_date DATETIME NULL,
    reservation_status ENUM('Reserved', 'Picked Up', 'Returned', 'Cancelled') NOT NULL DEFAULT 'Reserved',
    total_amount DECIMAL(10, 2) NOT NULL,
    CONSTRAINT fk_reservations_customers FOREIGN KEY (customer_id) REFERENCES customers(customer_id),
    CONSTRAINT fk_reservations_cars FOREIGN KEY (car_id) REFERENCES cars(car_id),
    CONSTRAINT fk_reservations_pickup_office FOREIGN KEY (pickup_office_id) REFERENCES offices(office_id),
    CONSTRAINT fk_reservations_return_office FOREIGN KEY (return_office_id) REFERENCES offices(office_id)
);

CREATE TABLE payments (
    payment_id INT PRIMARY KEY AUTO_INCREMENT,
    reservation_id INT NOT NULL,
    payment_date DATE NOT NULL,
    amount DECIMAL(10, 2) NOT NULL,
    payment_method ENUM('Cash', 'Card', 'Online') NOT NULL,
    payment_status ENUM('Paid', 'Pending', 'Refunded') NOT NULL DEFAULT 'Paid',
    CONSTRAINT fk_payments_reservations FOREIGN KEY (reservation_id) REFERENCES reservations(reservation_id)
);