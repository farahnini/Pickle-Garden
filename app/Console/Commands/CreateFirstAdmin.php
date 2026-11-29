<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class CreateFirstAdmin extends Command
{
    protected $signature = 'admin:create-first';

    protected $description = 'Create the first super admin from ADMIN_EMAIL and ADMIN_PASSWORD in .env (for servers without a terminal)';

    public function handle(): int
    {
        if (User::exists()) {
            $this->info('An account already exists. Nothing was changed.');

            return self::SUCCESS;
        }

        $email = (string) env('ADMIN_EMAIL');
        $password = (string) env('ADMIN_PASSWORD');

        if ($email === '' || $password === '') {
            $this->warn('No account yet. Set ADMIN_EMAIL and ADMIN_PASSWORD in .env and deploy again to create one.');

            return self::SUCCESS;
        }

        if (strlen($password) < 12) {
            $this->error('ADMIN_PASSWORD is too short (at least 12 characters). Nothing was changed.');

            return self::FAILURE;
        }

        User::create([
            'name' => 'Pickle Garden Super Admin',
            'email' => $email,
            'password' => $password,
            'role' => 'super_admin',
        ]);

        $this->info('Super admin created for '.$email.'. Remove ADMIN_PASSWORD from .env now.');

        return self::SUCCESS;
    }
}
