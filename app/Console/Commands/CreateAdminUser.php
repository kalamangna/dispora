<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class CreateAdminUser extends Command
{
    protected $signature = 'admin:create
        {username : Username akun admin}
        {--name=Admin Dispora : Nama tampilan akun}
        {--role=admin : Peran akun (admin atau super_admin)}';

    protected $description = 'Membuat atau memperbarui kata sandi akun admin panel Dispora.';

    public function handle(): int
    {
        $username = trim((string) $this->argument('username'));
        $name = trim((string) $this->option('name'));
        $role = trim((string) $this->option('role'));

        $check = Validator::make([
            'username' => $username,
            'role' => $role,
        ], [
            'username' => ['required', 'string', 'max:64', 'regex:/^[a-zA-Z0-9._-]+$/'],
            'role' => ['required', Rule::in(array_keys(User::ROLES))],
        ]);

        if ($check->fails()) {
            foreach ($check->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $password = (string) $this->secret('Kata sandi (minimal 8 karakter)');
        if (mb_strlen($password) < 8) {
            $this->error('Kata sandi minimal 8 karakter.');

            return self::FAILURE;
        }

        $confirmation = (string) $this->secret('Ulangi kata sandi');
        if ($password !== $confirmation) {
            $this->error('Konfirmasi kata sandi tidak cocok.');

            return self::FAILURE;
        }

        $user = User::updateOrCreate(
            ['username' => $username],
            [
                'name' => $name !== '' ? $name : 'Admin Dispora',
                'role' => $role,
                'password' => $password,
            ],
        );

        $action = $user->wasRecentlyCreated ? 'dibuat' : 'diperbarui';
        $this->info("Akun {$user->roleLabel()} ({$user->username}) berhasil {$action}.");

        return self::SUCCESS;
    }
}
