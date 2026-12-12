<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Core\Session;

class RoleMiddleware
{
    public function handle(?string $requiredRole = null): void
    {
        $user = auth_user();
        if (!$user || ($requiredRole !== null && ($user['role'] ?? '') !== $requiredRole)) {
            Session::flash('error', 'Anda tidak memiliki hak akses ke halaman tersebut.');
            header('Location: ' . base_url('/'));
            exit;
        }
    }
}