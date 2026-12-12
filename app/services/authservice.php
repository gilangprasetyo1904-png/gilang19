<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Logger;
use App\Core\Security;
use App\Core\Session;
use App\Models\User;
use RuntimeException;

class AuthService
{
    private User $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    public function register(array $data): int
    {
        $existing = $this->userModel->findByEmail($data['email']);
        if ($existing !== null) {
            throw new RuntimeException('Email sudah terdaftar. Silakan gunakan email lain atau masuk ke akun Anda.');
        }

        $hashedPassword = password_hash($data['password'], PASSWORD_BCRYPT);

        $userId = $this->userModel->create([
            'role_id' => 2, // Customer
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $hashedPassword,
            'phone' => $data['phone'] ?? '',
            'is_active' => 1,
        ]);

        Logger::info('New customer registered', ['user_id' => $userId, 'email' => $data['email']]);
        return $userId;
    }

    public function attemptLogin(string $email, string $password): array
    {
        $rateKey = 'login_' . mb_strtolower(trim($email)) . '_' . ($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0');

        if (!Security::checkRateLimit($rateKey)) {
            throw new RuntimeException('Terlalu banyak percobaan masuk yang gagal. Silakan coba lagi dalam 15 menit.');
        }

        $user = $this->userModel->findByEmail($email);
        if ($user === null || !password_verify($password, $user['password'])) {
            Security::recordFailedAttempt($rateKey);
            throw new RuntimeException('Email atau kata sandi yang Anda masukkan salah.');
        }

        if ((int) $user['is_active'] !== 1) {
            throw new RuntimeException('Akun Anda sedang dinonaktifkan. Hubungi Administrator toko.');
        }

        Security::clearRateLimit($rateKey);
        Session::regenerate();

        $permissions = $this->userModel->getPermissions((int) $user['role_id']);

        $sessionUser = [
            'id' => (int) $user['id'],
            'role_id' => (int) $user['role_id'],
            'role' => $user['role'],
            'role_display' => $user['role_display'],
            'name' => $user['name'],
            'email' => $user['email'],
            'phone' => $user['phone'],
            'is_active' => (int) $user['is_active'],
            'permissions' => $permissions,
        ];

        Session::set('user', $sessionUser);
        Logger::info('User logged in', ['user_id' => $user['id'], 'role' => $user['role']]);

        return $sessionUser;
    }

    public function resetPassword(string $email, string $phone, string $newPassword): void
    {
        $user = $this->userModel->findByEmail($email);
        if ($user === null) {
            throw new RuntimeException('Akun dengan alamat email tersebut tidak ditemukan.');
        }

        if (trim((string) $user['phone']) !== trim($phone)) {
            throw new RuntimeException('Nomor telepon tidak cocok dengan data yang terdaftar pada akun ini.');
        }

        $hashed = password_hash($newPassword, PASSWORD_BCRYPT);
        $this->userModel->updatePassword((int) $user['id'], $hashed);

        Logger::info('Password reset completed', ['user_id' => $user['id']]);
    }

    public function logout(): void
    {
        Session::destroy();
    }
}