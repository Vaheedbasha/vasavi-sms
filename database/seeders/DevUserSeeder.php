<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Synthetic accounts for local development and tests only.
 * Pilot and production provision accounts with `php artisan sms:create-admin`.
 */
class DevUserSeeder extends Seeder
{
    public function run(): void
    {
        $password = env('SEED_PASSWORD', 'password');

        User::query()->updateOrCreate(
            ['email' => 'admin@vasavipipes.test'],
            [
                'name' => 'Stores Admin (dev)',
                'password' => $password,
                'role' => Role::Admin,
                'is_active' => true,
            ],
        );

        User::query()->updateOrCreate(
            ['email' => 'operator@vasavipipes.test'],
            [
                'name' => 'Stores Operator (dev)',
                'password' => $password,
                'role' => Role::StoresOperator,
                'is_active' => true,
            ],
        );
    }
}
