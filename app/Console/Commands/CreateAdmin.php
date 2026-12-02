<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

/**
 * Console command to create an administrator or recover access.
 *
 * @author abdullah
 */
class CreateAdmin extends Command
{
    protected $signature = 'amanus:admin {email}';

    protected $description = 'Create an administrator, or restore access to an existing one';

    public function handle(): int
    {
        $data = ['email' => (string) $this->argument('email'), 'password' => (string) $this->secret('Password')];
        $validator = Validator::make($data, ['email' => ['required', 'email'], 'password' => ['required', Password::defaults()]]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $user = User::query()->firstOrNew(['email' => $data['email']]);
        $user->name = $user->name ?: 'مدير النظام';
        $user->password = $data['password'];
        $user->forceFill([
            'role' => User::ADMIN, 'is_active' => true,
            'two_factor_secret' => null, 'two_factor_recovery_codes' => null, 'two_factor_confirmed_at' => null,
        ])->save();

        $this->info('Administrator is ready.');

        return self::SUCCESS;
    }
}
