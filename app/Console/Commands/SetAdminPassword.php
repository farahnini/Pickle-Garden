<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class SetAdminPassword extends Command
{
    protected $signature = 'admin:password {email : Email of the admin account}';

    protected $description = 'Set a new password for an admin account (typed hidden, never shown)';

    public function handle(): int
    {
        $user = User::where('email', $this->argument('email'))->first();

        if (! $user) {
            $this->error('No account uses that email.');

            return self::FAILURE;
        }

        $password = (string) $this->secret('New password (at least 12 characters)');

        if (strlen($password) < 12) {
            $this->error('Too short. Nothing was changed.');

            return self::FAILURE;
        }

        if ($password !== (string) $this->secret('Type it again')) {
            $this->error('The two entries did not match. Nothing was changed.');

            return self::FAILURE;
        }

        $user->update(['password' => $password]);
        $this->info('Password changed for '.$user->email.'.');

        return self::SUCCESS;
    }
}
