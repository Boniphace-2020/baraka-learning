<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;

class LessonController extends Controller
{
    private function authorizeInstructor(Course $course): void
    {
        if ($course->user_id !== auth()->id()) {
            abort(403, 'You are not the instructor of this course.');
        }
    }

    public function index(Course $course)
    {
        $this->authorizeInstructor($course);

        $lessons = $course->lessons()->orderBy('order')->get();

        return Inertia::render('Lessons/Index', [
            'course' => $course,
            'lessons' => $lessons,
        ]);
    }

    public function show(Course $course, Lesson $lesson)
    {
        if ($lesson->course_id !== $course->id) abort(404);

        $lesson->load('quizzes');

        return Inertia::render('Lessons/Show', [
            'lesson' => $lesson,
            'course' => $course,
        ]);
    }

    public function create(Course $course)
    {
        $this->authorizeInstructor($course);

        return Inertia::render('Lessons/Create', [
            'course' => $course,
        ]);
    }

    public function store(Request $request, Course $course)
    {
        $this->authorizeInstructor($course);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:lessons,slug',
            'content' => 'nullable|string',
            'video_url' => 'nullable|url|max:2048',
            'status' => 'nullable|string|in:draft,published,archived',
        ]);

        $validated['course_id'] = $course->id;
        $validated['slug'] = $validated['slug'] ?? Str::slug($validated['title']);
        $validated['order'] = $course->lessons()->max('order') + 1;

        Lesson::create($validated);

        return redirect()->route('courses.lessons.index', $course)
            ->with('success', 'Lesson created successfully.');
    }

    public function edit(Course $course, Lesson $lesson)
    {
        if ($lesson->course_id !== $course->id) abort(404);
        $this->authorizeInstructor($course);

        return Inertia::render('Lessons/Edit', [
            'lesson' => $lesson,
            'course' => $course,
        ]);
    }

    public function update(Request $request, Course $course, Lesson $lesson)
    {
        if ($lesson->course_id !== $course->id) abort(404);
        $this->authorizeInstructor($course);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:lessons,slug,' . $lesson->id,
            'content' => 'nullable|string',
            'video_url' => 'nullable|url|max:2048',
            'status' => 'nullable|string|in:draft,published,archived',
            'order' => 'nullable|integer|min:0',
        ]);

        $validated['slug'] = $validated['slug'] ?? Str::slug($validated['title']);
        $lesson->update($validated);

        return redirect()->route('courses.lessons.index', $course)
            ->with('success', 'Lesson updated successfully.');
    }

    public function destroy(Course $course, Lesson $lesson)
    {
        if ($lesson->course_id !== $course->id) abort(404);
        $this->authorizeInstructor($course);

        $lesson->delete();

        return redirect()->route('courses.lessons.index', $course)
            ->with('success', 'Lesson deleted successfully.');
    }
}
