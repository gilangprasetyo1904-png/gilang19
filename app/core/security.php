<?php

declare(strict_types=1);

namespace App\Core;

use RuntimeException;

class Security
{
    public static function escape(?string $value): string
    {
        return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    public static function csrfToken(): string
    {
        Session::start();
        $token = Session::get('csrf_token') ?? Session::get('_csrf_token');
        if (!is_string($token) || strlen($token) < 32) {
            $token = bin2hex(random_bytes(32));
            Session::set('csrf_token', $token);
            Session::set('_csrf_token', $token);
        }
        return $token;
    }

    public static function csrfField(): string
    {
        return '<input type="hidden" name="csrf_token" value="' . self::escape(self::csrfToken()) . '">';
    }

    public static function verifyCsrfToken(?string $token = null): bool
    {
        Session::start();
        $submittedToken = $token ?? ($_POST['csrf_token'] ?? $_POST['_csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
        $sessionToken = Session::get('csrf_token') ?? Session::get('_csrf_token');

        if (!is_string($sessionToken) || !is_string($submittedToken) || $submittedToken === '') {
            return false;
        }
        return hash_equals($sessionToken, $submittedToken);
    }

    public static function verifyCsrf(?string $token = null): bool
    {
        return self::verifyCsrfToken($token);
    }

    public static function checkRateLimit(string $key, int $maxAttempts = 5, int $decaySeconds = 300): bool
    {
        Session::start();
        $limits = Session::get('_rate_limits', []);
        $now = time();

        if (!isset($limits[$key]) || ($limits[$key]['reset_at'] ?? 0) <= $now) {
            return true;
        }

        return ($limits[$key]['attempts'] ?? 0) < $maxAttempts;
    }

    public static function hitRateLimit(string $key, int $decaySeconds = 300): int
    {
        Session::start();
        $limits = Session::get('_rate_limits', []);
        $now = time();

        if (!isset($limits[$key]) || ($limits[$key]['reset_at'] ?? 0) <= $now) {
            $limits[$key] = [
                'attempts' => 1,
                'reset_at' => $now + $decaySeconds,
            ];
        } else {
            $limits[$key]['attempts']++;
        }

        Session::set('_rate_limits', $limits);
        return $limits[$key]['attempts'];
    }

    public static function clearRateLimit(string $key): void
    {
        Session::start();
        $limits = Session::get('_rate_limits', []);
        unset($limits[$key]);
        Session::set('_rate_limits', $limits);
    }

    public static function uploadImage(array $file, string $subFolder = 'uploads', int $maxSizeBytes = 2097152): string
    {
        if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
            throw new RuntimeException('File gambar wajib dipilih dan gagal diunggah.');
        }

        if (($file['size'] ?? 0) > $maxSizeBytes) {
            $maxMb = round($maxSizeBytes / 1048576, 1);
            throw new RuntimeException("Ukuran gambar maksimal {$maxMb} MB.");
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']);
        $allowedMimes = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp',
        ];

        if (!isset($allowedMimes[$mime])) {
            throw new RuntimeException('Format file harus berupa JPG, PNG, atau WEBP.');
        }

        $cleanSub = trim($subFolder, '/\\');
        $targetDir = dirname(__DIR__, 2) . '/public/uploads/' . $cleanSub;
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0775, true);
        }

        $filename = date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $allowedMimes[$mime];
        $destination = $targetDir . '/' . $filename;

        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            throw new RuntimeException('Gagal menyimpan file gambar ke server.');
        }

        return $cleanSub . '/' . $filename;
    }
}