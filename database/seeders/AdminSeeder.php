<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/** There is no default password: it comes from the environment or is generated once. */
/**
 * Creates the first administrator; there is no default password.
 *
 * @author abdullah
 */
class AdminSeeder extends Seeder
{
    public function run(): void
    {
        if (User::query()->where('role', User::ADMIN)->exists()) {
            return;
        }

        $email = (string) config('amanus.admin_email');
        $password = (string) config('amanus.admin_password');
        $generated = $password === '';
        $password = $generated ? Str::password(18) : $password;

        $admin = new User(['name' => 'مدير النظام', 'email' => $email, 'password' => $password]);
        $admin->forceFill(['role' => User::ADMIN, 'must_change_password' => $generated])->save();

        $this->command?->info("Administrator created: $email");
        if ($generated) {
            $this->command?->warn("Temporary password (shown once): $password");
        }
    }
}
