<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Models\Post;
use App\Support\GradeCalculator;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

/** Every query starts from the signed-in user, so no record id comes from the URL. */
class PortalController extends Controller
{
    public function dashboard(Request $request): View
    {
        $student = $request->user()->load('program');
        $grades = $this->grades($request);

        return view('portal.dashboard', [
            'student' => $student,
            'summary' => $this->summary($grades),
            'latest' => $grades->sortByDesc('updated_at')->take(5),
            'due' => $student->payments()->whereNull('paid_at')->orderBy('due_date')->get(),
            'posts' => Post::query()->published()->limit(4)->get(),
        ]);
    }

    private function grades(Request $request): Collection
    {
        return $request->user()->enrollments()->where('is_published', true)->with('course')
            ->orderByDesc('academic_year')->orderBy('semester')->get();
    }

    public function results(Request $request): View
    {
        $grades = $this->grades($request);

        return view('portal.grades', [
            'terms' => $grades->groupBy(fn ($e) => $e->academic_year.' – الفصل '.$e->semester),
            'summary' => $this->summary($grades),
        ]);
    }

    public function transcript(Request $request): View
    {
        $grades = $this->grades($request);

        return view('portal.transcript', [
            'student' => $request->user()->load('program'),
            'terms' => $grades->groupBy(fn ($e) => $e->academic_year.' – الفصل '.$e->semester),
            'summary' => $this->summary($grades),
        ]);
    }

    public function payments(Request $request): View
    {
        return view('portal.payments', ['payments' => $request->user()->payments()->latest()->get()]);
    }

    public function documents(Request $request): View
    {
        $programId = $request->user()->program_id;

        return view('portal.documents', [
            'program' => $request->user()->program?->load('courses'),
            'documents' => Document::query()
                ->where(fn ($q) => $q->whereNull('program_id')->orWhere('program_id', $programId))
                ->orderBy('type')->orderBy('semester')->get(),
        ]);
    }

    private function summary(Collection $grades): array
    {
        $passed = $grades->filter(fn ($e) => $e->status() === 'passed');

        return [
            'average' => GradeCalculator::average($grades->map(fn ($e) => ['total' => $e->total(), 'hours' => $e->course->credit_hours])),
            'courses' => $grades->count(),
            'passed' => $passed->count(),
            'hours' => $passed->sum(fn ($e) => $e->course->credit_hours),
        ];
    }
}
