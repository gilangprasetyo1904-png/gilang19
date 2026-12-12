<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Core\Validator;
use App\Services\AuthService;
use App\Services\CartService;
use RuntimeException;

class AuthController extends Controller
{
    private AuthService $authService;

    public function __construct()
    {
        $this->authService = new AuthService();
    }

    public function showLogin(): void
    {
        if (is_logged_in()) {
            $this->redirect(is_admin() ? 'admin/dashboard' : '/');
        }

        $this->view('auth/login', [
            'title' => 'Masuk Akun — ' . config('name'),
        ]);
    }

    public function login(): void
    {
        $this->verifyCsrfOrAbort();
        $this->setOldInput($_POST);

        $validator = new Validator();
        $valid = $validator->validate($_POST, [
            'email' => 'required|email',
            'password' => 'required|min:6',
        ], [
            'email' => 'Email',
            'password' => 'Kata Sandi',
        ]);

        if (!$valid) {
            Session::flash('error', (string) $validator->firstError());
            $this->redirect('login');
        }

        try {
            $user = $this->authService->attemptLogin((string) $_POST['email'], (string) $_POST['password']);

            // Sinkronisasi keranjang tamu ke database jika pelanggan
            if ($user['role'] === 'customer' && class_exists(CartService::class)) {
                (new CartService())->syncGuestCartToDatabase((int) $user['id']);
            }

            Session::flash('success', 'Selamat datang kembali, ' . $user['name'] . '!');
            $this->redirect($user['role'] === 'admin' ? 'admin/dashboard' : '/');
        } catch (RuntimeException $e) {
            Session::flash('error', $e->getMessage());
            $this->redirect('login');
        }
    }

    public function showRegister(): void
    {
        if (is_logged_in()) {
            $this->redirect('/');
        }

        $this->view('auth/register', [
            'title' => 'Daftar Akun Baru — ' . config('name'),
        ]);
    }

    public function register(): void
    {
        $this->verifyCsrfOrAbort();
        $this->setOldInput($_POST);

        $validator = new Validator();
        $valid = $validator->validate($_POST, [
            'name' => 'required|min:3|max:120',
            'email' => 'required|email|max:150',
            'phone' => 'required|min:9|max:20',
            'password' => 'required|min:6|confirmed',
        ], [
            'name' => 'Nama Lengkap',
            'email' => 'Email',
            'phone' => 'Nomor WhatsApp / Telepon',
            'password' => 'Kata Sandi',
        ]);

        if (!$valid) {
            Session::flash('error', (string) $validator->firstError());
            $this->redirect('register');
        }

        try {
            $this->authService->register($_POST);
            Session::flash('success', 'Pendaftaran berhasil! Silakan masuk menggunakan akun baru Anda.');
            $this->redirect('login');
        } catch (RuntimeException $e) {
            Session::flash('error', $e->getMessage());
            $this->redirect('register');
        }
    }

    public function showResetPassword(): void
    {
        $this->view('auth/reset_password', [
            'title' => 'Atur Ulang Kata Sandi — ' . config('name'),
        ]);
    }

    public function resetPassword(): void
    {
        $this->verifyCsrfOrAbort();
        $this->setOldInput($_POST);

        $validator = new Validator();
        $valid = $validator->validate($_POST, [
            'email' => 'required|email',
            'phone' => 'required|min:9',
            'password' => 'required|min:6|confirmed',
        ], [
            'email' => 'Email Terdaftar',
            'phone' => 'Nomor Telepon Terdaftar',
            'password' => 'Kata Sandi Baru',
        ]);

        if (!$valid) {
            Session::flash('error', (string) $validator->firstError());
            $this->redirect('reset-password');
        }

        try {
            $this->authService->resetPassword(
                (string) $_POST['email'],
                (string) $_POST['phone'],
                (string) $_POST['password']
            );
            Session::flash('success', 'Kata sandi berhasil diperbarui. Silakan masuk dengan kata sandi baru.');
            $this->redirect('login');
        } catch (RuntimeException $e) {
            Session::flash('error', $e->getMessage());
            $this->redirect('reset-password');
        }
    }

    public function logout(): void
    {
        $this->verifyCsrfOrAbort();
        $this->authService->logout();
        Session::start();
        Session::flash('success', 'Anda telah keluar dari akun.');
        $this->redirect('login');
    }
}