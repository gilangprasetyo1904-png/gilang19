<?php

declare(strict_types=1);

use App\Core\Security;
use App\Core\Session;

if (!function_exists('config')) {
    function config(string $key, mixed $default = null): mixed
    {
        static $cfg = null;
        if ($cfg === null) {
            $cfg = require __DIR__ . '/../../config/app.php';
        }

        $segments = explode('.', $key);
        $value = $cfg;

        foreach ($segments as $segment) {
            if (!is_array($value) || !array_key_exists($segment, $value)) {
                return $default;
            }
            $value = $value[$segment];
        }

        return $value;
    }
}

if (!function_exists('base_url')) {
    function base_url(string $path = ''): string
    {
        $url = rtrim((string) config('url', 'http://localhost/toko-komputer-gilang/public'), '/');
        $cleanPath = ltrim($path, '/');
        return $cleanPath !== '' ? $url . '/' . $cleanPath : $url;
    }
}

if (!function_exists('asset_url')) {
    function asset_url(string $path): string
    {
        return base_url('assets/' . ltrim($path, '/'));
    }
}

if (!function_exists('upload_url')) {
    function upload_url(?string $path): string
    {
        if (!empty($path)) {
            $cleanPath = ltrim($path, '/');
            $fullDiskPath = dirname(__DIR__, 2) . '/public/uploads/' . $cleanPath;
            if (file_exists($fullDiskPath) && is_file($fullDiskPath)) {
                return base_url('uploads/' . $cleanPath);
            }
        }

        $label = !empty($path) ? basename($path) : 'TOKO GILANG';
        return 'data:image/svg+xml;charset=UTF-8,' . rawurlencode(
            '<svg xmlns="http://www.w3.org/2000/svg" width="400" height="300" fill="#e2e8f0">' .
            '<rect width="100%" height="100%" rx="8"/>' .
            '<text x="50%" y="46%" dominant-baseline="middle" text-anchor="middle" fill="#475569" font-family="sans-serif" font-weight="bold" font-size="16">TOKO GILANG</text>' .
            '<text x="50%" y="58%" dominant-baseline="middle" text-anchor="middle" fill="#64748b" font-family="sans-serif" font-size="13">' . htmlspecialchars($label, ENT_QUOTES, 'UTF-8') . '</text>' .
            '</svg>'
        );
    }
}

if (!function_exists('e')) {
    function e(?string $value): string
    {
        return Security::escape($value);
    }
}

if (!function_exists('csrf_field')) {
    function csrf_field(): string
    {
        return Security::csrfField();
    }
}

if (!function_exists('format_rupiah')) {
    function format_rupiah(int|float|string|null $amount): string
    {
        $num = (float) ($amount ?? 0);
        return 'Rp ' . number_format($num, 0, ',', '.');
    }
}

if (!function_exists('format_tanggal')) {
    function format_tanggal(?string $datetime, bool $withTime = false): string
    {
        if (empty($datetime)) {
            return '-';
        }
        $timestamp = strtotime($datetime);
        if ($timestamp === false) {
            return $datetime;
        }

        $bulan = [
            1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
            'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des',
        ];

        $tgl = date('d', $timestamp) . ' ' . $bulan[(int) date('n', $timestamp)] . ' ' . date('Y', $timestamp);
        if ($withTime) {
            $tgl .= ' ' . date('H:i', $timestamp);
        }
        return $tgl;
    }
}

if (!function_exists('slugify')) {
    function slugify(string $text): string
    {
        $text = mb_strtolower(trim($text), 'UTF-8');
        $text = preg_replace('/[^a-z0-9\s-]/', '', $text);
        $text = preg_replace('/[\s-]+/', '-', $text);
        return trim((string) $text, '-');
    }
}

if (!function_exists('old')) {
    function old(string $key, mixed $default = ''): string
    {
        $oldInput = Session::get('_old_input', []);
        return e((string) ($oldInput[$key] ?? $default));
    }
}

if (!function_exists('auth_user')) {
    function auth_user(): ?array
    {
        return Session::get('user');
    }
}

if (!function_exists('is_logged_in')) {
    function is_logged_in(): bool
    {
        return Session::has('user');
    }
}

if (!function_exists('is_admin')) {
    function is_admin(): bool
    {
        $user = auth_user();
        return is_array($user) && ($user['role'] ?? '') === 'admin';
    }
}