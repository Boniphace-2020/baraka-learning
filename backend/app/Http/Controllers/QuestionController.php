<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\Question;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class QuestionController extends Controller
{
    public function store(Request $request, Quiz $quiz): RedirectResponse
    {
        if ($quiz->course->user_id !== auth()->id()) abort(403);

        $validated = $request->validate([
            'question_text' => ['required', 'string'],
            'type' => ['required', 'string', 'in:multiple_choice,true_false,essay'],
            'options' => ['nullable', 'array'],
            'correct_answer' => ['nullable', 'array'],
            'points' => ['required', 'integer', 'min:1'],
        ]);

        $validated['quiz_id'] = $quiz->id;
        $validated['order'] = $quiz->questions()->max('order') + 1;

        Question::create($validated);

        return redirect()->back()->with('success', 'Question added.');
    }

    public function update(Request $request, Quiz $quiz, Question $question): RedirectResponse
    {
        if ($quiz->course->user_id !== auth()->id()) abort(403);
        if ($question->quiz_id !== $quiz->id) abort(404);

        $validated = $request->validate([
            'question_text' => ['required', 'string'],
            'type' => ['required', 'string', 'in:multiple_choice,true_false,essay'],
            'options' => ['nullable', 'array'],
            'correct_answer' => ['nullable', 'array'],
            'points' => ['required', 'integer', 'min:1'],
        ]);

        $question->update($validated);

        return redirect()->back()->with('success', 'Question updated.');
    }

    public function destroy(Quiz $quiz, Question $question): RedirectResponse
    {
        if ($quiz->course->user_id !== auth()->id()) abort(403);
        if ($question->quiz_id !== $quiz->id) abort(404);

        $question->delete();

        return redirect()->back()->with('success', 'Question deleted.');
    }
}
