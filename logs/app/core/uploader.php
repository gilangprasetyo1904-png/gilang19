<?php

declare(strict_types=1);

namespace App\Core;

use RuntimeException;

class Uploader
{
    public static function uploadImage(array $file, string $subFolder = 'products'): string
    {
        if (!isset($file['error']) || is_array($file['error'])) {
            throw new RuntimeException('Parameter unggahan file tidak valid.');
        }

        switch ($file['error']) {
            case UPLOAD_ERR_OK:
                break;
            case UPLOAD_ERR_NO_FILE:
                throw new RuntimeException('Tidak ada file yang dipilih untuk diunggah.');
            case UPLOAD_ERR_INI_SIZE:
            case UPLOAD_ERR_FORM_SIZE:
                throw new RuntimeException('Ukuran file melebihi batas maksimal yang diizinkan.');
            default:
                throw new RuntimeException('Terjadi kesalahan saat mengunggah file.');
        }

        $config = require __DIR__ . '/../../config/app.php';
        $maxSize = $config['upload']['max_size'] ?? (2 * 1024 * 1024);
        $allowedMimes = $config['upload']['allowed_mimes'] ?? [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ];

        if ($file['size'] > $maxSize) {
            throw new RuntimeException('Ukuran gambar maksimal 2MB.');
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($file['tmp_name']);

        if (!array_key_exists($mimeType, $allowedMimes)) {
            throw new RuntimeException('Format gambar harus berupa JPG, PNG, atau WEBP.');
        }

        $extension = $allowedMimes[$mimeType];
        $safeFolder = preg_replace('/[^a-zA-Z0-9_-]/', '', $subFolder);
        $targetDir = rtrim($config['upload']['base_path'], '/') . '/' . $safeFolder;

        if (!is_dir($targetDir) && !mkdir($targetDir, 0755, true)) {
            Logger::error('Failed to create upload directory', ['dir' => $targetDir]);
            throw new RuntimeException('Gagal menyiapkan direktori penyimpanan file.');
        }

        $fileName = date('Ymd_His') . '_' . bin2hex(random_bytes(8)) . '.' . $extension;
        $destination = $targetDir . '/' . $fileName;

        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            Logger::error('Failed to move uploaded file', ['destination' => $destination]);
            throw new RuntimeException('Gagal menyimpan file yang diunggah ke server.');
        }

        return $safeFolder . '/' . $fileName;
    }

    public static function delete(?string $relativePath): void
    {
        if (empty($relativePath)) {
            return;
        }

        $config = require __DIR__ . '/../../config/app.php';
        $basePath = realpath($config['upload']['base_path']);
        $fullPath = realpath($config['upload']['base_path'] . '/' . ltrim($relativePath, '/'));

        if ($basePath && $fullPath && str_starts_with($fullPath, $basePath) && is_file($fullPath)) {
            unlink($fullPath);
        }
    }
}