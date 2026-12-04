<?php

namespace App\Console\Commands;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

/**
 * Creates the first Admin account on an empty installation.
 *
 * Pilot and production must never rely on the demo seeder, so the first
 * account is provisioned explicitly with this command.
 */
class CreateAdminCommand extends Command
{
    protected $signature = 'sms:create-admin
                            {--name= : Display name}
                            {--email= : Login email}
                            {--password= : Password (prompted securely when omitted)}';

    protected $description = 'Create an Admin account for the Stores Management System';

    public function handle(): int
    {
        $name = $this->option('name') ?: $this->ask('Admin name');
        $email = $this->option('email') ?: $this->ask('Admin email');
        $password = $this->option('password') ?: $this->secret('Password (minimum 8 characters)');

        $validator = Validator::make(
            compact('name', 'email', 'password'),
            [
                'name' => ['required', 'string', 'max:150'],
                'email' => ['required', 'email', 'max:190', 'unique:users,email'],
                'password' => ['required', 'string', 'min:8'],
            ],
        );

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $this->error($message);
            }

            return self::FAILURE;
        }

        $user = User::query()->create([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'role' => Role::Admin,
            'is_active' => true,
        ]);

        $this->info("Admin account created: {$user->email}");

        return self::SUCCESS;
    }
}
