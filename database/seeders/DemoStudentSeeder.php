<?php

namespace Database\Seeders;

use App\Models\Enrollment;
use App\Models\Payment;
use App\Models\Program;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/** Fictional student for local trials only. */
/**
 * Fictional student for local trials only.
 *
 * @author abdullah
 */
class DemoStudentSeeder extends Seeder
{
    public function run(): void
    {
        if (User::query()->where('email', 'student@example.com')->exists()) {
            return;
        }
        $program = Program::query()->where('slug', 'college-nursing')->firstOrFail();
        $password = Str::password(16);

        $student = new User([
            'name' => 'طالب تجريبي', 'email' => 'student@example.com', 'password' => $password,
            'student_number' => 'DEMO-0001', 'program_id' => $program->id, 'study_year' => 1,
        ]);
        $student->forceFill(['role' => User::STUDENT])->save();

        foreach ($program->courses()->where('study_year', 1)->get() as $i => $course) {
            Enrollment::query()->create([
                'user_id' => $student->id, 'course_id' => $course->id,
                'academic_year' => '2025-2026', 'semester' => $course->semester,
                'practical_mark' => $course->semester === 1 ? 28 + $i % 10 : null,
                'theory_mark' => $course->semester === 1 ? 38 + ($i * 3) % 18 : null,
                'attendance_percent' => 86, 'is_published' => true,
            ]);
        }
        Payment::query()->create(['user_id' => $student->id, 'title' => 'قسط تجريبي – الفصل الأول', 'amount' => 500, 'paid_at' => now()]);
        Payment::query()->create(['user_id' => $student->id, 'title' => 'قسط تجريبي – الفصل الثاني', 'amount' => 500, 'due_date' => now()->addMonth()]);

        $this->command?->warn("Demo student: student@example.com / $password");
    }
}
