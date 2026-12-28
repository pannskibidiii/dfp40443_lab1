<?php
// Muatkan autoload Composer & pustaka phpdotenv (Langkah 6)
require_once __DIR__ . '/vendor/autoload.php';

if (file_exists(__DIR__ . '/.env')) {
    $dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
    $dotenv->load();
}

// Ambil tetapan daripada .env (guna nilai lalai jika tiada)
$timezone = $_ENV['APP_TIMEZONE'] ?? 'Asia/Kuala_Lumpur';
$course   = $_ENV['APP_COURSE'] ?? 'DFP40443 Full Stack Web Development';
$message  = $_ENV['APP_MESSAGE'] ?? 'Persekitaran pembangunan sedia digunakan.';

// Maklum balas JSON bergaya REST
date_default_timezone_set($timezone);
header('Content-Type: application/json; charset=utf-8');

$system_status = [
    'status'  => 'success',
    'course'  => $course,
    'server'  => [
        'software' => $_SERVER['SERVER_SOFTWARE'] ?? 'Tidak diketahui',
        'php'      => PHP_VERSION,
        'protocol' => $_SERVER['SERVER_PROTOCOL'] ?? 'HTTP/1.1',
        'method'   => $_SERVER['REQUEST_METHOD'] ?? 'GET',
    ],
    'env_loaded' => file_exists(__DIR__ . '/.env'),
    'message'    => $message,
    'time'       => date('d/m/Y H:i:s'),
];

http_response_code(200);
echo json_encode($system_status, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
