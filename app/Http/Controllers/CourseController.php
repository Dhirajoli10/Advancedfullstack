<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;

class CourseController extends Controller
{
    private function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'duration' => 'required|integer|min:1|max:104',
            'fee' => 'required|numeric|min:0|max:999999.99',
            'difficulty' => 'required|in:Easy,Medium,Hard',
            'is_active' => 'sometimes|boolean',
        ];
    }

    public function index(Request $request): View
    {
        $courses = $request->user()->role === 'admin'
            ? Course::latest()->paginate(10)
            : $request->user()->courses()->latest()->paginate(10);

        return view('courses.index', compact('courses'));
    }

    public function search(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'search' => ['sometimes', 'nullable', 'string', 'max:255'],
        ]);
        $search = trim($validated['search'] ?? '');

        $query = $request->user()->role === 'admin'
            ? Course::query()
            : $request->user()->courses();

        if ($search !== '') {
            $query->whereRaw('LOWER(name) LIKE ?', ['%'.Str::lower($search).'%']);
        }

        $courses = $query->latest()->get([
            'id',
            'name',
            'duration',
            'fee',
            'difficulty',
            'is_active',
        ]);

        return response()->json($courses);
    }

    public function create(): View
    {
        return view('courses.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules());

        $data['is_active'] = $request->boolean('is_active');

        $request->user()->courses()->create($data);

        return redirect()->route('courses.index')
            ->with('success', 'Course created successfully.');
    }

    public function show(Course $course): View
    {
        Gate::authorize('manage-course', $course);

        return view('courses.show', compact('course'));
    }

    public function edit(Course $course): View
    {
        Gate::authorize('manage-course', $course);

        return view('courses.edit', compact('course'));
    }

    public function update(Request $request, Course $course): RedirectResponse
    {
        Gate::authorize('manage-course', $course);

        $data = $request->validate($this->rules());

        $data['is_active'] = $request->boolean('is_active');

        $course->update($data);

        return redirect()->route('courses.index')
            ->with('success', 'Course updated successfully.');
    }

    public function destroy(Course $course): RedirectResponse
    {
        Gate::authorize('manage-course', $course);

        $course->delete();

        return redirect()->route('courses.index')
            ->with('success', 'Course deleted successfully.');
    }
}
