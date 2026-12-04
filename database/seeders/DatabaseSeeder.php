<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $email = config('app.admin.email');
        $password = config('app.admin.password');
        $name = config('app.admin.name', 'Administrador');

        if ($email === null && $password === null) {
            return;
        }

        if (! filter_var($email, FILTER_VALIDATE_EMAIL) || ! is_string($password) || strlen($password) < 16) {
            throw new RuntimeException('Configure ADMIN_EMAIL válido e ADMIN_PASSWORD com pelo menos 16 caracteres.');
        }

        $admin = User::firstOrNew(['email' => $email]);
        $admin->name = $name;
        $admin->password = $password;
        $admin->is_admin = true;
        $admin->save();
    }
}
