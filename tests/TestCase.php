<?php

namespace Tests;

use App\Models\Program;
use App\Models\User;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Str;

/**
 * TestCase.
 *
 * @author abdullah
 */
abstract class TestCase extends BaseTestCase
{
    protected const PASSWORD = 'Correct-Horse-9!';

    protected function makeUser(string $role = User::STUDENT, array $force = []): User
    {
        $user = new User([
            'name' => 'Test '.$role,
            'email' => Str::lower(Str::random(10)).'@example.com',
            'password' => self::PASSWORD,
        ]);
        if ($role === User::STUDENT) {
            $user->student_number = Str::upper(Str::random(8));
            $user->program_id = Program::query()->where('slug', 'college-nursing')->value('id');
            $user->study_year = 1;
        }
        $user->forceFill(['role' => $role, 'is_active' => true] + $force)->save();

        return $user;
    }
}
