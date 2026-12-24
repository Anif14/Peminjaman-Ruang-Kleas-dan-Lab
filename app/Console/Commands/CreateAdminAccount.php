<?php

namespace App\Console\Commands;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class CreateAdminAccount extends Command
{
    protected $signature = 'admin:create
                            {--role= : Role pengelola (akademik atau sarpras)}
                            {--name= : Nama lengkap petugas}
                            {--username= : Username login unik}
                            {--nip= : NIP / NIDN petugas (opsional)}
                            {--email= : Email kampus (opsional)}
                            {--department= : Unit kerja / bagian (opsional)}
                            {--password= : Kata sandi (kosongkan agar ditanyakan secara tersembunyi)}';

    protected $description = 'Membuat akun pengelola (Bagian Akademik atau Admin Sarpras) secara aman melalui terminal';

    public function handle(): int
    {
        $this->info('=== Pembuatan Akun Pengelola Sistem (Akademik / Sarpras) ===');

        $role = $this->option('role') ?: $this->choice(
            'Pilih Role Akun Admin',
            [User::ROLE_AKADEMIK, User::ROLE_SARPRAS],
            0
        );

        $name = $this->option('name') ?: $this->ask('Nama Lengkap Petugas');
        $username = $this->option('username') ?: $this->ask('Username untuk Login');
        $nip = $this->option('nip') ?: $this->ask('NIP / NIDN Petugas (opsional, tekan Enter jika dikosongkan)');
        $email = $this->option('email') ?: $this->ask('Email Kampus (opsional, tekan Enter jika dikosongkan)');
        $defaultDept = $role === User::ROLE_AKADEMIK
            ? 'BAAIK STMIK AMIKOM Surakarta'
            : 'Unit Sarpras STMIK AMIKOM Surakarta';
        $department = $this->option('department') ?: $this->ask('Unit Kerja / Bagian', $defaultDept);

        $password = $this->option('password');
        if (!$password) {
            $password = $this->secret('Kata Sandi Akun (minimal 6 karakter, ketikan tidak ditampilkan)');
            $confirm = $this->secret('Ulangi Kata Sandi');
            if ($password !== $confirm) {
                $this->error('Konfirmasi kata sandi tidak cocok. Pembuatan akun dibatalkan.');

                return self::FAILURE;
            }
        }

        $payload = [
            'role' => strtolower(trim((string) $role)),
            'name' => trim((string) $name),
            'username' => trim((string) $username),
            'nidn_nip' => $nip ? trim((string) $nip) : null,
            'email' => $email ? trim((string) $email) : null,
            'department' => $department ? trim((string) $department) : null,
            'password' => (string) $password,
        ];

        $validator = Validator::make($payload, [
            'role' => ['required', Rule::in([User::ROLE_AKADEMIK, User::ROLE_SARPRAS])],
            'name' => ['required', 'string', 'max:150'],
            'username' => ['required', 'string', 'max:60', 'unique:users,username'],
            'nidn_nip' => ['nullable', 'string', 'max:40', 'unique:users,nidn_nip'],
            'email' => ['nullable', 'email', 'max:150', 'unique:users,email'],
            'department' => ['nullable', 'string', 'max:120'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $err) {
                $this->error('• ' . $err);
            }

            return self::FAILURE;
        }

        $admin = User::create([
            'name' => $payload['name'],
            'username' => $payload['username'],
            'email' => $payload['email'],
            'nim' => null,
            'nidn_nip' => $payload['nidn_nip'],
            'role' => $payload['role'],
            'department' => $payload['department'],
            'is_active' => true,
            'password' => Hash::make($payload['password']),
        ]);

        ActivityLog::record(
            $admin->id,
            'Buat Akun Admin via Terminal CLI (' . $admin->roleLabel() . ' - ' . $admin->username . ')',
            'user',
            $admin->id,
            'Dibuat melalui perintah php artisan admin:create'
        );

        $this->info('Akun ' . $admin->roleLabel() . ' berhasil dibuat dan dienkripsi di database!');
        $this->table(
            ['ID', 'Nama', 'Username Login', 'Role', 'Unit'],
            [[$admin->id, $admin->name, $admin->username, $admin->roleLabel(), $admin->department]]
        );

        return self::SUCCESS;
    }
}
