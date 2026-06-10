SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS services (
    id       INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    name     VARCHAR(100)  NOT NULL,
    price    DECIMAL(10,2) NOT NULL,
    duration INT           NOT NULL,
    category VARCHAR(60)   NOT NULL DEFAULT '',
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS bookings (
    id             INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    full_name      VARCHAR(100)  NOT NULL,
    gender         ENUM('Zenski','Muski','Ostalo') NOT NULL,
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

CREATE TABLE IF NOT EXISTS booking_services (
    booking_id INT UNSIGNED NOT NULL,
    service_id INT UNSIGNED NOT NULL,
    PRIMARY KEY (booking_id, service_id),
    CONSTRAINT fk_bs_booking FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE,
    CONSTRAINT fk_bs_service FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO services (name, price, duration, category) VALUES
('Klasican manikir', 1500.00, 120, 'Manikir'),
('Gel lak', 2500.00, 120, 'Manikir'),
('Nadogradnja noktiju', 3500.00, 120, 'Manikir'),
('Korekcija noktiju', 2800.00, 120, 'Manikir'),
('Klasican pedikir', 2500.00, 120, 'Pedikir'),
('Spa pedikir', 4500.00, 120, 'Pedikir'),
('Ciscenje lica', 3000.00, 60, 'Tretmani lica'),
('Hidratantni tretman lica', 3500.00, 60, 'Tretmani lica'),
('Hemijski piling', 5500.00, 60, 'Tretmani lica'),
('Sminkanje za dnevne prilike', 2500.00, 150, 'Sminkanje'),
('Profesionalno vecernje sminkanje', 4000.00, 150, 'Sminkanje'),
('Depilacija celih nogu', 1800.00, 30, 'Depilacija i Obrve'),
('Korekcija obrva', 600.00, 30, 'Depilacija i Obrve'),
('Farbanje obrva i trepavica', 1200.00, 30, 'Depilacija i Obrve');

INSERT INTO bookings (full_name, gender, phone, date, start_time, end_time, total_duration, total_price) VALUES
('Ana Jovanovic', 'Zenski', '0601234567', DATE(NOW() + INTERVAL 1 DAY), '10:00:00', '12:00:00', 120, 1500.00),
('Milica Petrovic', 'Zenski', '0642345678', DATE(NOW() + INTERVAL 1 DAY), '13:00:00', '15:30:00', 150, 4000.00),
('Jovana Nikolic', 'Zenski', '0653456789', DATE(NOW() + INTERVAL 2 DAY), '09:00:00', '11:00:00', 120, 2500.00),
('Marko Djordjevic', 'Muski', '0664567890', DATE(NOW() + INTERVAL 2 DAY), '14:00:00', '15:00:00', 60, 3000.00),
('Sofija Lazic', 'Zenski', '0675678901', DATE(NOW() + INTERVAL 3 DAY), '11:00:00', '13:00:00', 120, 2500.00),
('Tamara Stankovic', 'Zenski', '0616789012', DATE(NOW() + INTERVAL 4 DAY), '15:00:00', '17:30:00', 150, 6500.00),
('Ivana Djuric', 'Zenski', '0627890123', DATE(NOW() + INTERVAL 5 DAY), '08:00:00', '10:00:00', 120, 4500.00);

INSERT INTO booking_services (booking_id, service_id) VALUES
(1, 1), (2, 10), (3, 2), (4, 7), (5, 5), (6, 11), (6, 13), (7, 6);
