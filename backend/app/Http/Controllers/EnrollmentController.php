<?php

namespace App\Http\Controllers;

use App\Models\Enrollment;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'course_id' => 'required|exists:courses,id',
        ]);

        Enrollment::create([
            'user_id' => auth()->id(),
            'course_id' => $validated['course_id'],
            'status' => 'active',
        ]);

        return redirect()->back();
    }

    public function destroy(Enrollment $enrollment)
    {
        if ($enrollment->user_id !== auth()->id()) {
            abort(403);
        }

        $enrollment->delete();

        return redirect()->back();
    }
}
