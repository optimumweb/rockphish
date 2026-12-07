<?php

namespace Database\Seeders;

use App\Models\Account;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Provision a default account and an admin user.
     *
     * Public registration is disabled, so this is how the first admin is
     * created. Override the credentials via env (ADMIN_EMAIL / ADMIN_PASSWORD)
     * or change them immediately after seeding.
     */
    public function run(): void
    {
        $account = Account::firstOrCreate(
            ['name' => 'Rockphish'],
        );

        $email = env('ADMIN_EMAIL', 'admin@rockphish.test');

        User::updateOrCreate(
            ['email' => $email],
            [
                'account_id' => $account->id,
                'name' => 'Administrator',
                'password' => Hash::make(env('ADMIN_PASSWORD', 'password')),
                'email_verified_at' => now(),
                'is_account_admin' => true,
            ],
        );

        $this->command?->info("Admin user ready: {$email}");
    }
}
