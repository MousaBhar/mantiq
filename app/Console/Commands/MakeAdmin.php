<?php

namespace App\Console\Commands;

use App\Models\Role;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class MakeAdmin extends Command
{
    protected $signature = 'mantiq:make-admin {email : Email of the administrator} {--name= : Name (when creating a new account)} {--password= : Password (asked interactively if omitted)}';

    protected $description = 'Create an administrator account, or promote an existing user to administrator';

    public function handle(): int
    {
        $email = strtolower(trim($this->argument('email')));
        $role = Role::where('slug', 'admin')->first();

        if (! $role) {
            $this->error('Roles are missing. Run: php artisan migrate --seed');

            return self::FAILURE;
        }

        $user = User::where('email', $email)->first();

        if ($user) {
            $user->forceFill(['role_id' => $role->id])->save();
            $this->info("{$email} is now an administrator.");

            return self::SUCCESS;
        }

        $password = $this->option('password') ?: $this->secret('Password (min 10 characters)');

        if (strlen((string) $password) < 10) {
            $this->error('The password must be at least 10 characters.');

            return self::FAILURE;
        }

        (new User)->forceFill([
            'name' => $this->option('name') ?: 'Administrator',
            'email' => $email,
            'password' => Hash::make($password),
            'role_id' => $role->id,
            'email_verified_at' => now(),
        ])->save();

        $this->info("Administrator {$email} created.");

        return self::SUCCESS;
    }
}
