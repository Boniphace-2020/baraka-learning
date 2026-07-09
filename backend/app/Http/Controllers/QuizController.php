<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Quiz;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class QuizController extends Controller
{
    private function authorizeInstructor(Course $course): void
    {
        if ($course->user_id !== auth()->id()) {
            abort(403);
        }
    }

    public function index(Course $course): Response
    {
        $quizzes = $course->quizzes()->withCount('questions')->latest()->get();

        return Inertia::render('Quizzes/Index', [
            'course' => $course->only('id', 'title', 'slug'),
            'quizzes' => $quizzes,
        ]);
    }

    public function create(Course $course): Response
    {
        $this->authorizeInstructor($course);

        return Inertia::render('Quizzes/Create', [
            'course' => $course->only('id', 'title'),
            'lessons' => $course->lessons()->select('id', 'title')->get(),
        ]);
    }

    public function store(Request $request, Course $course): RedirectResponse
    {
        $this->authorizeInstructor($course);

        $validated = $request->validate([
            'lesson_id' => ['nullable', 'exists:lessons,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'passing_score' => ['required', 'integer', 'min:0', 'max:100'],
        ]);

        $course->quizzes()->create($validated);

        return redirect()->route('courses.quizzes.index', $course)
            ->with('success', 'Quiz created successfully.');
    }

    public function show(Course $course, Quiz $quiz): Response
    {
        if ($quiz->course_id !== $course->id) abort(404);

        $quiz->load(['questions' => fn ($q) => $q->orderBy('order')]);

        return Inertia::render('Quizzes/Show', [
            'course' => $course->only('id', 'title', 'slug'),
            'quiz' => $quiz,
        ]);
    }

    public function edit(Course $course, Quiz $quiz): Response
    {
        if ($quiz->course_id !== $course->id) abort(404);
        $this->authorizeInstructor($course);

        return Inertia::render('Quizzes/Edit', [
            'course' => $course->only('id', 'title'),
            'quiz' => $quiz->load('questions'),
            'lessons' => $course->lessons()->select('id', 'title')->get(),
        ]);
    }

    public function update(Request $request, Course $course, Quiz $quiz): RedirectResponse
    {
        if ($quiz->course_id !== $course->id) abort(404);
        $this->authorizeInstructor($course);

        $validated = $request->validate([
            'lesson_id' => ['nullable', 'exists:lessons,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'passing_score' => ['required', 'integer', 'min:0', 'max:100'],
        ]);

        $quiz->update($validated);

        return redirect()->route('courses.quizzes.index', $course)
            ->with('success', 'Quiz updated successfully.');
    }

    public function destroy(Course $course, Quiz $quiz): RedirectResponse
    {
        if ($quiz->course_id !== $course->id) abort(404);
        $this->authorizeInstructor($course);

        $quiz->delete();

        return redirect()->route('courses.quizzes.index', $course)
            ->with('success', 'Quiz deleted successfully.');
    }
}
