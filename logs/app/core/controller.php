<?php

declare(strict_types=1);

namespace App\Core;

use RuntimeException;

abstract class Controller
{
    protected function view(string $viewPath, array $data = [], ?string $layout = 'layouts/app'): void
    {
        $viewsDir = __DIR__ . '/../Views/';
        $fullViewFile = $viewsDir . str_replace('.', '/', $viewPath) . '.php';

        if (!is_file($fullViewFile)) {
            throw new RuntimeException("File view tidak ditemukan: {$viewPath}");
        }

        extract($data, EXTR_SKIP);

        ob_start();
        require $fullViewFile;
        $content = ob_get_clean();

        Session::remove('_old_input');

        if ($layout !== null) {
            $normalizedLayout = str_replace('.', '/', $layout);
            $layoutFile = $viewsDir . $normalizedLayout . '.php';

            if (!is_file($layoutFile) && !str_starts_with($normalizedLayout, 'layouts/')) {
                $layoutFile = $viewsDir . 'layouts/' . $normalizedLayout . '.php';
            }

            if (!is_file($layoutFile)) {
                throw new RuntimeException("File layout tidak ditemukan: {$layout}");
            }
            require $layoutFile;
        } else {
            echo $content;
        }
    }

    protected function redirect(string $path): never
    {
        $target = str_starts_with($path, 'http') ? $path : base_url($path);
        header("Location: {$target}");
        exit;
    }

    protected function back(): never
    {
        $referer = $_SERVER['HTTP_REFERER'] ?? base_url('/');
        header("Location: {$referer}");
        exit;
    }

    protected function json(array $payload, int $statusCode = 200): never
    {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($payload, JSON_UNESCAPED_UNICODE);
        exit;
    }

    protected function verifyCsrfOrAbort(): void
    {
        $token = $_POST['_csrf_token'] ?? $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? null;
        if (!Security::verifyCsrfToken(is_string($token) ? $token : null)) {
            Logger::warning('CSRF verification failed', [
                'uri' => $_SERVER['REQUEST_URI'] ?? '',
                'ip' => $_SERVER['REMOTE_ADDR'] ?? '',
            ]);
            Session::flash('error', 'Sesi keamanan tidak valid atau telah kedaluwarsa. Silakan muat ulang halaman.');
            $this->back();
        }
    }

    protected function setOldInput(array $input): void
    {
        unset($input['password'], $input['password_confirmation'], $input['_csrf_token'], $input['csrf_token']);
        Session::set('_old_input', $input);
    }
}