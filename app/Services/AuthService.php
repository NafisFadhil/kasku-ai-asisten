<?php

namespace App\Services;

use App\DTO\AuthResult;
use App\Models\User;
use App\Repositories\UserRepository;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthService
{
    private const ROLE_MATRIX = [
        'record_transaction' => ['pemilik_umkm', 'staf_keuangan'],
        'manage_category' => ['pemilik_umkm', 'staf_keuangan'],
        'cancel_transaction' => ['pemilik_umkm'],
        'delete_transaction' => ['pemilik_umkm'],
        'manage_settings' => ['pemilik_umkm'],
        'export_report' => ['pemilik_umkm', 'konsultan_umkm'],
        'view_dashboard' => ['pemilik_umkm', 'staf_keuangan', 'konsultan_umkm'],
        'view_reports' => ['pemilik_umkm', 'staf_keuangan', 'konsultan_umkm'],
        'view_history' => ['pemilik_umkm', 'staf_keuangan', 'konsultan_umkm'],
        'view_help' => ['pemilik_umkm', 'staf_keuangan', 'konsultan_umkm'],
    ];

    public function __construct(
        private UserRepository $userRepo
    ) {}

    public function verifyByChatId(string $chatId): AuthResult
    {
        $user = $this->userRepo->findByChatId($chatId);

        if ($user === null) {
            return new AuthResult(
                isValid: false,
                message: 'Akun Telegram Anda belum terhubung. Ketik /hubungkan <email_terdaftar> (contoh: /hubungkan pemilik@tokosejahtera.id).'
            );
        }

        if (! $user->isActive()) {
            return new AuthResult(
                isValid: false,
                userId: $user->id_user,
                peranAkses: $user->peran_akses,
                message: 'Akun Anda sedang nonaktif. Hubungi pemilik usaha.'
            );
        }

        return new AuthResult(
            isValid: true,
            userId: $user->id_user,
            peranAkses: $user->peran_akses,
            sessionToken: 'tg_' . $chatId,
            message: 'Terverifikasi',
            user: $user
        );
    }

    public function verifyWebLogin(string $email, string $password): AuthResult
    {
        $user = $this->userRepo->findByEmail($email);

        if ($user === null || ! Hash::check($password, $user->password_hash)) {
            return new AuthResult(
                isValid: false,
                message: 'Email atau kata sandi tidak sesuai.'
            );
        }

        if (! $user->isActive()) {
            return new AuthResult(
                isValid: false,
                userId: $user->id_user,
                peranAkses: $user->peran_akses,
                message: 'Akun Anda sedang dinonaktifkan.'
            );
        }

        return new AuthResult(
            isValid: true,
            userId: $user->id_user,
            peranAkses: $user->peran_akses,
            sessionToken: Str::random(40),
            message: 'Login berhasil',
            user: $user
        );
    }

    public function checkRoleAccess(User $user, string $feature): bool
    {
        if (! $user->isActive()) {
            return false;
        }

        if (isset(self::ROLE_MATRIX[$feature])) {
            return in_array($user->peran_akses, self::ROLE_MATRIX[$feature], true);
        }

        return $user->hasRole($feature);
    }
}
