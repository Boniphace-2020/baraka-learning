<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Course;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;
use Inertia\Response;

class CourseController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Courses/Index', [
            'courses' => Course::with('instructor', 'category')
                ->where('status', 'published')
                ->paginate(12),
            'categories' => Category::all(),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Courses/Create', [
            'categories' => Category::all(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'unique:courses,slug'],
            'description' => ['required', 'string'],
            'thumbnail' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'string', 'in:draft,published,archived'],
        ]);

        $validated['user_id'] = $request->user()->id;

        Course::create($validated);

        return Redirect::route('courses.index');
    }

    public function show(Course $course): Response
    {
        $course->load([
            'instructor',
            'category',
            'lessons',
            'quizzes',
            'enrollments',
        ]);

        return Inertia::render('Courses/Show', [
            'course' => $course,
            'lessons' => $course->lessons,
            'quizzes' => $course->quizzes,
            'instructor' => $course->instructor,
        ]);
    }

    public function edit(Course $course): Response
    {
        if ($course->user_id !== auth()->id()) {
            abort(403);
        }

        return Inertia::render('Courses/Edit', [
            'course' => $course,
            'categories' => Category::all(),
        ]);
    }

    public function update(Request $request, Course $course): RedirectResponse
    {
        if ($course->user_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'unique:courses,slug,' . $course->id],
            'description' => ['required', 'string'],
            'thumbnail' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'string', 'in:draft,published,archived'],
        ]);

        $course->update($validated);

        return Redirect::route('courses.index');
    }

    public function destroy(Course $course): RedirectResponse
    {
        if ($course->user_id !== auth()->id()) {
            abort(403);
        }

        $course->delete();

        return Redirect::route('courses.index');
    }

    public function manage(): Response
    {
        return Inertia::render('Courses/Manage', [
            'courses' => Course::with('instructor', 'category')
                ->where('user_id', auth()->id())
                ->withCount('lessons', 'enrollments')
                ->get(),
        ]);
    }
}
