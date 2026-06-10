DROP DATABASE IF EXISTS beauty_bar;

CREATE DATABASE beauty_bar CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE beauty_bar;

CREATE TABLE services (
    id       INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    name     VARCHAR(100)  NOT NULL,
    price    DECIMAL(10,2) NOT NULL,
    duration INT           NOT NULL,
    category VARCHAR(60)   NOT NULL DEFAULT '',
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE bookings (
    id             INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    full_name      VARCHAR(100)  NOT NULL,
    gender         ENUM('Ženski','Muški','Ostalo') NOT NULL,
    phone          VARCHAR(20)   NOT NULL,
    date           DATE          NOT NULL,
    start_time     TIME          NOT NULL,
    end_time       TIME          NOT NULL,
    total_duration INT           NOT NULL,
    total_price    DECIMAL(10,2) NOT NULL,
    created_at     TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    INDEX idx_date (date),
    INDEX idx_date_times (date, start_time, end_time)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE booking_services (
    booking_id INT UNSIGNED NOT NULL,
    service_id INT UNSIGNED NOT NULL,
    PRIMARY KEY (booking_id, service_id),
    CONSTRAINT fk_bs_booking FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE,
    CONSTRAINT fk_bs_service FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO services (name, price, duration, category) VALUES
('Klasičan manikir',                  1500.00, 120, 'Manikir'),
('Gel lak',                           2500.00, 120, 'Manikir'),
('Nadogradnja noktiju',               3500.00, 120, 'Manikir'),
('Korekcija noktiju',                 2800.00, 120, 'Manikir'),
('Klasičan pedikir',                  2500.00, 120, 'Pedikir'),
('Spa pedikir',                       4500.00, 120, 'Pedikir'),
('Čišćenje lica',                     3000.00,  60, 'Tretmani lica'),
('Hidratantni tretman lica',          3500.00,  60, 'Tretmani lica'),
('Hemijski piling',                   5500.00,  60, 'Tretmani lica'),
('Šminkanje za dnevne prilike',       2500.00, 150, 'Šminkanje'),
('Profesionalno večernje šminkanje',  4000.00, 150, 'Šminkanje'),
('Depilacija celih nogu',             1800.00,  30, 'Depilacija & Obrve'),
('Korekcija obrva',                    600.00,  30, 'Depilacija & Obrve'),
('Farbanje obrva i trepavica',        1200.00,  30, 'Depilacija & Obrve');

INSERT INTO bookings (full_name, gender, phone, date, start_time, end_time, total_duration, total_price) VALUES
('Ana Jovanović',    'Ženski', '0601234567', DATE(NOW() + INTERVAL 1 DAY), '10:00:00', '12:00:00', 120, 1500.00),
('Milica Petrović',  'Ženski', '0642345678', DATE(NOW() + INTERVAL 1 DAY), '13:00:00', '15:30:00', 150, 4000.00),
('Jovana Nikolić',   'Ženski', '0653456789', DATE(NOW() + INTERVAL 2 DAY), '09:00:00', '11:00:00', 120, 2500.00),
('Marko Đorđević',   'Muški',  '0664567890', DATE(NOW() + INTERVAL 2 DAY), '14:00:00', '15:00:00',  60, 3000.00),
('Sofija Lazić',     'Ženski', '0675678901', DATE(NOW() + INTERVAL 3 DAY), '11:00:00', '13:00:00', 120, 2500.00),
('Tamara Stanković', 'Ženski', '0616789012', DATE(NOW() + INTERVAL 4 DAY), '15:00:00', '17:30:00', 150, 6500.00),
('Ivana Đurić',      'Ženski', '0627890123', DATE(NOW() + INTERVAL 5 DAY), '08:00:00', '10:00:00', 120, 4500.00);

INSERT INTO booking_services (booking_id, service_id) VALUES
(1, 1),
(2, 10),
(3, 2),
(4, 7),
(5, 5),
(6, 11),
(6, 13),
(7, 6);
