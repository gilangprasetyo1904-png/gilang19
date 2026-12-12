<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Core\Validator;
use App\Models\Address;
use App\Models\User;

class ProfileController extends Controller
{
    private User $userModel;
    private Address $addressModel;

    public function __construct()
    {
        $this->userModel = new User();
        $this->addressModel = new Address();
    }

    public function index(): void
    {
        $auth = auth_user();
        $userId = (int) $auth['id'];

        $user = $this->userModel->findById($userId);
        $addresses = $this->addressModel->getByUser($userId);

        $this->view('customer/profile', [
            'title' => 'Profil & Buku Alamat — ' . config('name'),
            'user' => $user,
            'addresses' => $addresses,
        ]);
    }

    public function updateProfile(): void
    {
        $this->verifyCsrfOrAbort();
        $userId = (int) auth_user()['id'];

        $validator = new Validator();
        $valid = $validator->validate($_POST, [
            'name' => 'required|min:3|max:120',
            'phone' => 'required|min:9|max:20',
        ], [
            'name' => 'Nama Lengkap',
            'phone' => 'Nomor Telepon',
        ]);

        if (!$valid) {
            Session::flash('error', (string) $validator->firstError());
            $this->redirect('profil');
        }

        $this->userModel->updateProfile($userId, $_POST);

        $sessionUser = auth_user();
        $sessionUser['name'] = trim((string) $_POST['name']);
        $sessionUser['phone'] = trim((string) $_POST['phone']);
        Session::set('user', $sessionUser);

        Session::flash('success', 'Data profil berhasil diperbarui.');
        $this->redirect('profil');
    }

    public function updatePassword(): void
    {
        $this->verifyCsrfOrAbort();
        $userId = (int) auth_user()['id'];

        $validator = new Validator();
        $valid = $validator->validate($_POST, [
            'current_password' => 'required',
            'password' => 'required|min:6|confirmed',
        ], [
            'current_password' => 'Kata Sandi Saat Ini',
            'password' => 'Kata Sandi Baru',
        ]);

        if (!$valid) {
            Session::flash('error', (string) $validator->firstError());
            $this->redirect('profil');
        }

        $user = $this->userModel->findById($userId);
        if (!$user || !password_verify((string) $_POST['current_password'], $user['password'])) {
            Session::flash('error', 'Kata sandi saat ini tidak sesuai.');
            $this->redirect('profil');
        }

        $this->userModel->updatePassword($userId, password_hash((string) $_POST['password'], PASSWORD_BCRYPT));
        Session::flash('success', 'Kata sandi berhasil diubah.');
        $this->redirect('profil');
    }

    public function storeAddress(): void
    {
        $this->verifyCsrfOrAbort();
        $userId = (int) auth_user()['id'];

        $validator = new Validator();
        $valid = $validator->validate($_POST, [
            'label' => 'required|max:50',
            'recipient_name' => 'required|min:3|max:120',
            'phone' => 'required|min:9|max:20',
            'address_line' => 'required|min:10',
            'city' => 'required|max:100',
            'province' => 'required|max:100',
            'postal_code' => 'required|min:5|max:10',
        ], [
            'label' => 'Label Alamat',
            'recipient_name' => 'Nama Penerima',
            'phone' => 'Nomor Telepon Penerima',
            'address_line' => 'Alamat Lengkap',
            'city' => 'Kota / Kabupaten',
            'province' => 'Provinsi',
            'postal_code' => 'Kode Pos',
        ]);

        if (!$valid) {
            Session::flash('error', (string) $validator->firstError());
            $this->redirect('profil');
        }

        $this->addressModel->create($userId, $_POST);
        Session::flash('success', 'Alamat pengiriman baru berhasil ditambahkan.');
        $this->redirect('profil');
    }

    public function setPrimaryAddress(string $id): void
    {
        $this->verifyCsrfOrAbort();
        $userId = (int) auth_user()['id'];

        $this->addressModel->setPrimary((int) $id, $userId);
        Session::flash('success', 'Alamat utama berhasil diperbarui.');
        $this->redirect('profil');
    }

    public function deleteAddress(string $id): void
    {
        $this->verifyCsrfOrAbort();
        $userId = (int) auth_user()['id'];

        $this->addressModel->delete((int) $id, $userId);
        Session::flash('success', 'Alamat berhasil dihapus.');
        $this->redirect('profil');
    }
}