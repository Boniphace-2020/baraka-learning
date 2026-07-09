<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class AdminController extends Controller
{
    public function dashboard(): Response
    {
        $totalUsers = User::count();
        $totalInstructors = User::where('role', 'instructor')->count();
        $totalStudents = User::where('role', 'student')->count();
        $totalCourses = Course::count();
        $totalEnrollments = Enrollment::count();
        $publishedCourses = Course::where('status', 'published')->count();
        $draftCourses = Course::where('status', 'draft')->count();

        $recentUsers = User::latest()->take(5)->get();
        $recentCourses = Course::with('instructor', 'category')->latest()->take(5)->get();
        $recentEnrollments = Enrollment::with('user', 'course')->latest()->take(5)->get();

        return Inertia::render('Admin/Dashboard', [
            'stats' => [
                'total_users' => $totalUsers,
                'total_instructors' => $totalInstructors,
                'total_students' => $totalStudents,
                'total_courses' => $totalCourses,
                'total_enrollments' => $totalEnrollments,
                'published_courses' => $publishedCourses,
                'draft_courses' => $draftCourses,
            ],
            'recentUsers' => $recentUsers,
            'recentCourses' => $recentCourses,
            'recentEnrollments' => $recentEnrollments,
        ]);
    }

    public function users(): Response
    {
        $users = User::latest()->paginate(15);

        return Inertia::render('Admin/Users', [
            'users' => $users,
        ]);
    }

    public function updateUserRole(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'role' => ['required', 'string', 'in:student,instructor,admin'],
        ]);

        $user->update(['role' => $validated['role']]);

        return Redirect::route('admin.users')->with('success', 'User role updated successfully.');
    }

    public function destroyUser(User $user): RedirectResponse
    {
        if ($user->id === auth()->id()) {
            return Redirect::route('admin.users')->with('error', 'You cannot delete yourself.');
        }

        $user->delete();

        return Redirect::route('admin.users')->with('success', 'User deleted successfully.');
    }

    public function courses(): Response
    {
        $courses = Course::with('instructor', 'category')
            ->withCount('lessons', 'enrollments')
            ->latest()
            ->paginate(15);

        return Inertia::render('Admin/Courses', [
            'courses' => $courses,
        ]);
    }

    public function destroyCourse(Course $course): RedirectResponse
    {
        $course->delete();

        return Redirect::route('admin.courses')->with('success', 'Course deleted successfully.');
    }

    public function categories(): Response
    {
        $categories = Category::withCount('courses')->latest()->get();

        return Inertia::render('Admin/Categories', [
            'categories' => $categories,
        ]);
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:categories,name'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $validated['slug'] = Str::slug($validated['name']);

        Category::create($validated);

        return Redirect::route('admin.categories')->with('success', 'Category created successfully.');
    }

    public function updateCategory(Request $request, Category $category): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:categories,name,' . $category->id],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $validated['slug'] = Str::slug($validated['name']);

        $category->update($validated);

        return Redirect::route('admin.categories')->with('success', 'Category updated successfully.');
    }

    public function destroyCategory(Category $category): RedirectResponse
    {
        if ($category->courses()->count() > 0) {
            return Redirect::route('admin.categories')->with('error', 'Cannot delete category with associated courses.');
        }

        $category->delete();

        return Redirect::route('admin.categories')->with('success', 'Category deleted successfully.');
    }
}
