<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            return Inertia::render('Dashboard', [
                'stats' => [
                    'total_courses' => Course::count(),
                    'enrolled_courses' => Enrollment::count(),
                    'completed_lessons' => 0,
                    'quiz_attempts' => 0,
                    'total_users' => User::count(),
                    'total_enrollments' => Enrollment::count(),
                ],
                'recentCourses' => Course::latest()->take(5)->get(),
                'recentEnrollments' => Enrollment::with('course')->latest()->take(5)->get(),
            ]);
        }

        if ($user->isInstructor()) {
            $courses = $user->courses()->withCount('enrollments')->latest()->get();

            return Inertia::render('Dashboard', [
                'stats' => [
                    'total_courses' => $courses->count(),
                    'enrolled_courses' => $courses->sum('enrollments_count'),
                    'completed_lessons' => 0,
                    'quiz_attempts' => 0,
                ],
                'recentCourses' => $courses,
                'recentEnrollments' => Enrollment::whereIn('course_id', $courses->pluck('id'))
                    ->with('course')->latest()->take(5)->get(),
            ]);
        }

        $enrollments = $user->enrollments()->with('course')->latest()->get();
        $completedLessons = $user->lessonProgress()->where('completed', true)->count();
        $quizAttempts = $user->quizAttempts()->count();

        return Inertia::render('Dashboard', [
            'stats' => [
                'total_courses' => Course::count(),
                'enrolled_courses' => $enrollments->count(),
                'completed_lessons' => $completedLessons,
                'quiz_attempts' => $quizAttempts,
            ],
            'recentCourses' => $enrollments->pluck('course'),
            'recentEnrollments' => $enrollments->take(5),
        ]);
    }
}
