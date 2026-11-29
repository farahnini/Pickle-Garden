<?php

namespace App\Console\Commands;

use App\Models\User;
use Dotenv\Dotenv;
use Illuminate\Console\Command;

class CreateFirstAdmin extends Command
{
    protected $signature = 'admin:create-first';

    protected $description = 'Create the first super admin from ADMIN_EMAIL and ADMIN_PASSWORD in .env (for servers without a terminal)';

    public function handle(): int
    {
        // Members have accounts too, so only an admin account counts here.
        if (User::whereIn('role', ['admin', 'super_admin'])->exists()) {
            $this->info('An admin account already exists. Nothing was changed.');

            return self::SUCCESS;
        }

        $path = app()->environmentFilePath();
        $contents = is_readable($path) ? (string) file_get_contents($path) : '';
        // Editors on Windows can leave a byte order mark that hides the first key.
        $file = Dotenv::parse(preg_replace('/^\xEF\xBB\xBF/', '', $contents));

        $email = trim((string) ($file['ADMIN_EMAIL'] ?? env('ADMIN_EMAIL')));
        $password = (string) ($file['ADMIN_PASSWORD'] ?? env('ADMIN_PASSWORD'));

        if ($email === '' || $password === '') {
            $this->warn('No admin account yet. Set ADMIN_EMAIL and ADMIN_PASSWORD in .env and deploy again to create one.');
            $this->report($path, $contents, $file);

            return self::SUCCESS;
        }

        if (strlen($password) < 12) {
            $this->error('ADMIN_PASSWORD is too short (at least 12 characters). Nothing was changed.');

            return self::FAILURE;
        }

        if (User::where('email', $email)->exists()) {
            $this->error('A non-admin account already uses '.$email.'. Use another ADMIN_EMAIL.');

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

    /** Say what the .env file holds, without ever printing a value. */
    private function report(string $path, string $contents, array $file): void
    {
        $this->line('Read file: '.$path.($contents === '' ? ' (missing, empty or unreadable)' : ''));

        if ($contents !== '') {
            $this->line('Last saved: '.date('Y-m-d H:i:s T', filemtime($path)));
        }

        foreach (['ADMIN_EMAIL', 'ADMIN_PASSWORD'] as $key) {
            $lines = preg_match_all('/^\s*'.$key.'\s*=/m', $contents);
            $state = ! array_key_exists($key, $file) ? 'not found' : ((string) $file[$key] === '' ? 'empty' : 'has a value');

            $this->line($key.': '.$state.' (lines in file: '.$lines.')');
        }
    }
}
