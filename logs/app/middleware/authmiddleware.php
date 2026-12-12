<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Core\Session;

class AuthMiddleware
{
    public function handle(?string $param = null): void
    {
        if (!is_logged_in()) {
            Session::flash('error', 'Silakan masuk ke akun Anda terlebih dahulu untuk melanjutkan.');
            header('Location: ' . base_url('login'));
            exit;
        }

        $user = auth_user();
        if (($user['is_active'] ?? 1) != 1) {
            Session::destroy();
            Session::start();
            Session::flash('error', 'Akun Anda telah dinonaktifkan oleh Administrator.');
            header('Location: ' . base_url('login'));
            exit;
        }
    }
}