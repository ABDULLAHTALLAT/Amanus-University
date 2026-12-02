<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\User;
use App\Support\AdminResources;
use App\Support\Audit;
use App\Support\RichText;
use App\Support\SafeUrl;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * Generic list / create / edit / delete for every resource in AdminResources.
 *
 * @author abdullah
 */
class ResourceController extends Controller
{
    public function index(Request $request, string $resource): View
    {
        $config = $this->config($request, $resource);
        $term = trim($request->string('q')->limit(100, '')->toString());

        $query = $this->query($config)->with($config['with'])
            ->when($term !== '', fn (Builder $q) => $q->where(function (Builder $inner) use ($config, $term) {
                $like = '%'.addcslashes($term, '%_\\').'%';
                foreach ($config['search'] as $column) {
                    if (str_contains($column, '.')) {
                        [$relation, $field] = explode('.', $column);
                        $inner->orWhereRelation($relation, $field, 'like', $like);
                    } else {
                        $inner->orWhere($column, 'like', $like);
                    }
                }
            }));

        return view('admin.resources.index', [
            'config' => $config,
            'term' => $term,
            'records' => $query->orderByDesc('id')->paginate(20)->withQueryString(),
        ]);
    }

    public function create(Request $request, string $resource): View
    {
        $config = $this->config($request, $resource);

        return view('admin.resources.form', ['config' => $config, 'fields' => $config['fields'](null), 'record' => null]);
    }

    public function store(Request $request, string $resource): RedirectResponse
    {
        $config = $this->config($request, $resource);
        $this->save($request, $config, new $config['model']);

        return redirect()->route('admin.resources.index', $resource)->with('status', 'تمت الإضافة.');
    }

    public function edit(Request $request, string $resource, int $id): View
    {
        $config = $this->config($request, $resource);
        $record = $this->query($config)->findOrFail($id);

        return view('admin.resources.form', ['config' => $config, 'fields' => $config['fields']($record), 'record' => $record]);
    }

    public function update(Request $request, string $resource, int $id): RedirectResponse
    {
        $config = $this->config($request, $resource);
        $this->save($request, $config, $this->query($config)->findOrFail($id));

        return redirect()->route('admin.resources.index', $resource)->with('status', 'تم حفظ التعديلات.');
    }

    public function destroy(Request $request, string $resource, int $id): RedirectResponse
    {
        $config = $this->config($request, $resource);
        $record = $this->query($config)->findOrFail($id);

        if ($record instanceof User) {
            if ($record->is($request->user())) {
                return back()->with('warning', 'لا يمكنك حذف حسابك.');
            }
        }

        try {
            $record->delete();
        } catch (QueryException $e) {
            // SQLSTATE 23000 = integrity constraint: another table still references this row.
            if ($e->getCode() !== '23000') {
                throw $e;
            }

            return back()->with('warning', 'لا يمكن الحذف لوجود سجلات مرتبطة به.');
        }

        if ($config['key'] === 'documents' && $record->file_path) {
            Storage::disk('public')->delete($record->file_path);
        }
        Audit::log($config['key'].'.deleted', '#'.$id);

        return back()->with('status', 'تم الحذف.');
    }

    private function config(Request $request, string $resource): array
    {
        $config = AdminResources::get($resource);
        abort_if($config['admin_only'] && ! $request->user()->isAdmin(), 403);

        return $config;
    }

    /** Base query limited to the resource scope (for example students only). */

    private function query(array $config): Builder
    {
        $query = $config['model']::query();
        foreach ($config['scope'] as $column => $value) {
            $query->whereIn($column, (array) $value);
        }

        return $query;
    }

    /** Validates, cleans, and stores a record together with its relations. */

    private function save(Request $request, array $config, Model $record): void
    {
        $fields = $config['fields']($record->exists ? $record : null);

        foreach ($fields as $name => $field) {
            if ($field['type'] === 'checkbox') {
                $request->merge([$name => $request->boolean($name)]);
            }
            if ($field['type'] === 'slug' && ! $request->filled($name)) {
                $request->merge([$name => $this->slug((string) $request->input($field['from']))]);
            }
        }

        $data = $request->validate(
            array_map(fn ($f) => $f['rules'], $fields),
            [],
            array_map(fn ($f) => $f['label'], $fields),
        );

        // $relations are synced after saving; $extra holds guarded columns set outside mass assignment.
        $relations = [];
        $extra = [];
        foreach ($fields as $name => $field) {
            switch ($field['type']) {
                case 'multiselect':
                    $relations[$field['relation']] = array_values(array_intersect(array_map('intval', $data[$name] ?? []), array_keys($field['options'])));
                    unset($data[$name]);
                    break;
                case 'richtext':
                    $data[$name] = RichText::clean($data[$name] ?? '');
                    break;
                case 'image':
                    $data[$name] = SafeUrl::image($data[$name] ?? '') ?: null;
                    break;
                case 'file':
                    unset($data[$name]);
                    if ($request->hasFile($name)) {
                        $old = $record->{$name};
                        $data[$name] = $request->file($name)->store('documents', 'public');
                        if ($old) {
                            Storage::disk('public')->delete($old);
                        }
                    }
                    break;
                case 'password':
                    if (blank($data[$name] ?? null)) {
                        unset($data[$name]);
                    } elseif (! $record->is($request->user())) {
                        // A password chosen by someone else is temporary.
                        $extra['must_change_password'] = true;
                    }
                    break;
            }
        }

        if ($record instanceof User) {
            $extra += $this->userGuards($request, $config, $record, $data);
            unset($data['role'], $data['is_active'], $data['reset_two_factor']);
        }
        if ($config['key'] === 'enrollments') {
            $this->checkEnrollment($record, $data);
        }

        // Record and relations are saved together or not at all.
        DB::transaction(function () use ($record, $data, $extra, $config, $relations) {
            $record->fill($data);
            $record->forceFill($extra + $config['force'])->save();
            foreach ($relations as $relation => $ids) {
                $record->{$relation}()->sync($ids);
            }
        });

        Audit::log($config['key'].($record->wasRecentlyCreated ? '.created' : '.updated'), '#'.$record->getKey());
    }

    /** Stops an administrator from locking themselves, or everyone, out. */
    private function userGuards(Request $request, array $config, User $record, array $data): array
    {
        $extra = ['is_active' => (bool) $data['is_active']];
        if (isset($data['role'])) {
            $extra['role'] = $data['role'];
        }
        if (! empty($data['reset_two_factor'])) {
            $extra += ['two_factor_secret' => null, 'two_factor_recovery_codes' => null, 'two_factor_confirmed_at' => null, 'two_factor_last_step' => null];
        }
        if ($record->is($request->user()) && (! $extra['is_active'] || ($extra['role'] ?? $record->role) !== $record->role)) {
            throw ValidationException::withMessages(['is_active' => 'لا يمكنك إيقاف حسابك أو تغيير صلاحيتك.']);
        }

        return $extra;
    }

    /** Business rules for marks: course belongs to the programme, mark limits, no duplicates. */

    private function checkEnrollment(Model $record, array $data): void
    {
        $course = Course::query()->findOrFail($data['course_id']);
        $student = User::query()->findOrFail($data['user_id']);

        if ($course->program_id !== $student->program_id) {
            throw ValidationException::withMessages(['course_id' => 'المقرر لا يتبع الفرع الدراسي لهذا الطالب.']);
        }
        if ($course->has_practical && ($data['theory_mark'] ?? 0) > 60) {
            throw ValidationException::withMessages(['theory_mark' => 'علامة النظري لهذا المقرر من 60.']);
        }
        if (! $course->has_practical && ($data['practical_mark'] ?? null) !== null) {
            throw ValidationException::withMessages(['practical_mark' => 'هذا المقرر نظري فقط.']);
        }
        $duplicate = $record->newQuery()
            ->where(collect($data)->only(['user_id', 'course_id', 'academic_year', 'semester'])->all())
            ->when($record->exists, fn ($q) => $q->whereKeyNot($record->getKey()))
            ->exists();
        if ($duplicate) {
            throw ValidationException::withMessages(['course_id' => 'الطالب مسجل في هذا المقرر لنفس الفصل.']);
        }
    }

    private function slug(string $text): string
    {
        $slug = trim((string) preg_replace('/[^\p{L}\p{N}]+/u', '-', Str::lower($text)), '-');

        return mb_substr($slug, 0, 180) ?: Str::lower(Str::random(8));
    }
}
