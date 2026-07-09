<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\LessonProgressController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\QuizAttemptController;
use App\Http\Controllers\QuizController;
use App\Models\Course;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'featuredCourses' => Course::with('instructor', 'category')
            ->where('status', 'published')
            ->latest()
            ->take(6)
            ->get(),
    ]);
});

Route::get('/become-instructor', function () {
    if (auth()->check() && auth()->user()->isInstructor()) {
        return redirect()->route('dashboard');
    }

    return \Inertia\Inertia::render('BecomeInstructor');
})->name('become-instructor');

Route::post('/become-instructor', function (\Illuminate\Http\Request $request) {
    $user = $request->user();

    if (! $user) {
        return redirect()->route('login');
    }

    if ($user->isInstructor()) {
        return redirect()->route('dashboard');
    }

    $user->update(['role' => 'instructor']);

    return redirect()->route('dashboard')->with('success', 'You are now an instructor!');
})->middleware('auth');

Route::get('/dashboard', [DashboardController::class, '__invoke'])
    ->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/my-courses', [CourseController::class, 'manage'])
        ->name('courses.manage');

    Route::resource('courses', CourseController::class)
        ->except(['index', 'show']);

    Route::resource('courses.lessons', LessonController::class);

    Route::resource('courses.quizzes', QuizController::class);
    Route::resource('quizzes.questions', QuestionController::class)
        ->only(['store', 'update', 'destroy']);

    Route::post('courses/{course}/enroll', [EnrollmentController::class, 'store'])
        ->name('courses.enroll');
    Route::delete('enrollments/{enrollment}', [EnrollmentController::class, 'destroy'])
        ->name('enrollments.destroy');

    Route::post('lessons/{lesson}/progress', [LessonProgressController::class, 'update'])
        ->name('lessons.progress');

    Route::get('quizzes/{quiz}/attempts', [QuizAttemptController::class, 'index'])
        ->name('quizzes.attempts.index');
    Route::post('quizzes/{quiz}/attempts', [QuizAttemptController::class, 'store'])
        ->name('quizzes.attempts.store');
    Route::get('quizzes/attempts/{attempt}', [QuizAttemptController::class, 'show'])
        ->name('quizzes.attempts.show');
});

Route::resource('courses', CourseController::class)
    ->only(['index', 'show']);

Route::middleware(['auth', 'verified', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::redirect('/', '/admin/dashboard');
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::patch('/users/{user}/role', [AdminController::class, 'updateUserRole'])->name('users.update-role');
    Route::delete('/users/{user}', [AdminController::class, 'destroyUser'])->name('users.destroy');
    Route::get('/courses', [AdminController::class, 'courses'])->name('courses');
    Route::delete('/courses/{course}', [AdminController::class, 'destroyCourse'])->name('courses.destroy');
    Route::get('/categories', [AdminController::class, 'categories'])->name('categories');
    Route::post('/categories', [AdminController::class, 'storeCategory'])->name('categories.store');
    Route::put('/categories/{category}', [AdminController::class, 'updateCategory'])->name('categories.update');
    Route::delete('/categories/{category}', [AdminController::class, 'destroyCategory'])->name('categories.destroy');
});

require __DIR__.'/auth.php';
