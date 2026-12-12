<?php

declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__));
define('APP_PATH', BASE_PATH . '/app');
define('PUBLIC_PATH', __DIR__);

// 1. PSR-4 Autoloader untuk Namespace App\
spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    $baseDir = APP_PATH . '/';

    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    $relativeClass = substr($class, $len);
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

    if (file_exists($file)) {
        require_once $file;
    }
});

// 2. Muat Helper Bawaan
$possibleHelpers = [
    APP_PATH . '/core/helpers.php',
    APP_PATH . '/Helpers/Helpers.php',
];
foreach ($possibleHelpers as $helperFile) {
    if (file_exists($helperFile)) {
        require_once $helperFile;
    }
}

// 3. Fungsi Global Tambahan
if (!function_exists('rupiah')) {
    function rupiah(float|int $amount): string
    {
        return 'Rp ' . number_format((float) $amount, 0, ',', '.');
    }
}

if (!function_exists('format_date')) {
    function format_date(?string $datetime): string
    {
        if (empty($datetime)) {
            return '-';
        }
        return date('d M Y, H:i', strtotime($datetime));
    }
}

if (!function_exists('status_badge')) {
    function status_badge(string $status): string
    {
        $map = [
            'pending'               => ['warning text-dark', 'Menunggu Pembayaran'],
            'pending_payment'       => ['warning text-dark', 'Menunggu Pembayaran'],
            'awaiting_verification' => ['info text-dark', 'Menunggu Verifikasi'],
            'waiting_verification'  => ['info text-dark', 'Menunggu Verifikasi'],
            'paid'                  => ['primary', 'Sudah Dibayar'],
            'processing'            => ['secondary', 'Sedang Diproses'],
            'shipped'               => ['info text-dark', 'Dikirim'],
            'completed'             => ['success', 'Selesai'],
            'cancelled'             => ['danger', 'Dibatalkan'],
            'unpaid'                => ['secondary', 'Belum Dibayar'],
            'verified'              => ['success', 'Terverifikasi'],
            'rejected'              => ['danger', 'Ditolak'],
        ];
        [$badgeClass, $label] = $map[$status] ?? ['secondary', ucfirst(str_replace('_', ' ', $status))];
        return '<span class="badge bg-' . $badgeClass . '">' . htmlspecialchars($label, ENT_QUOTES, 'UTF-8') . '</span>';
    }
}

// 4. Konfigurasi Timezone & Error Handling
$appConfig = require BASE_PATH . '/config/app.php';
date_default_timezone_set($appConfig['timezone'] ?? 'Asia/Jakarta');

if (!empty($appConfig['debug'])) {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
    error_reporting(0);
}

// 5. Mulai Session & Dispatch Router
\App\Core\Session::start();

$router = new \App\Core\Router();
require BASE_PATH . '/routes/web.php';

$requestUri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$requestMethod = $_SERVER['REQUEST_METHOD'] ?? 'GET';

$router->dispatch($requestUri, $requestMethod);