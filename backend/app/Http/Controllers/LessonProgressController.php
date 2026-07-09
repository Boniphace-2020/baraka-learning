<?php

namespace App\Http\Controllers;

use App\Models\Lesson;
use App\Models\LessonProgress;
use Illuminate\Http\JsonResponse;

class LessonProgressController extends Controller
{
    public function update(Lesson $lesson): JsonResponse
    {
        LessonProgress::updateOrCreate(
            [
                'user_id' => auth()->id(),
                'lesson_id' => $lesson->id,
            ],
            [
                'completed' => true,
            ]
        );

        return response()->json(['success' => true]);
    }
}
