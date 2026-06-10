<?php
declare(strict_types=1);

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'beauty_bar');

try {
    $pdo = new PDO(
        sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', DB_HOST, DB_NAME),
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    $isApi = str_contains($_SERVER['SCRIPT_NAME'] ?? '', '/api/');
    if ($isApi) {
        header('Content-Type: application/json');
        die(json_encode(['success' => false, 'error' => 'Greška u bazi podataka.']));
    }
    die('<h2 style="font-family:sans-serif;color:#c0392b">Greška: Nije moguće uspostaviti vezu sa bazom podataka.<br>Proveri da li je XAMPP MySQL server pokrenut i da li baza <strong>beauty_bar</strong> postoji.</h2>');
}
