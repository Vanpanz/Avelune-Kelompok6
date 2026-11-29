<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use LogicException;

class DemoAccountSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $accounts = [
            [
                'name' => config('auth.demo_accounts.user.name'),
                'email' => config('auth.demo_accounts.user.email'),
                'password' => config('auth.demo_accounts.user.password'),
                'role' => User::ROLE_USER,
            ],
            [
                'name' => config('auth.demo_accounts.admin.name'),
                'email' => config('auth.demo_accounts.admin.email'),
                'password' => config('auth.demo_accounts.admin.password'),
                'role' => User::ROLE_ADMIN,
            ],
        ];

        foreach ($accounts as $account) {
            if (! filled($account['email']) || ! filled($account['password'])) {
                throw new LogicException('Set the demo account email and password values in .env before seeding.');
            }

            $user = User::query()->firstOrNew(['email' => $account['email']]);
            $user->name = $account['name'];
            $user->password = $account['password'];
            $user->role = $account['role'];
            $user->save();
        }
    }
}
