<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\QuizAttempt;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;

class QuizAttemptController extends Controller
{
    public function index(Quiz $quiz)
    {
        $attempts = $quiz->attempts()
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return Inertia::render('Quizzes/Attempts', [
            'quiz' => $quiz->load('course'),
            'attempts' => $attempts,
        ]);
    }

    public function store(Request $request, Quiz $quiz): RedirectResponse
    {
        $existing = QuizAttempt::where('user_id', auth()->id())
            ->where('quiz_id', $quiz->id)
            ->first();

        if ($existing) {
            return redirect()->back()->with('error', 'You have already attempted this quiz.');
        }

        $validated = $request->validate([
            'answers' => ['required', 'array'],
            'answers.*.question_id' => ['required', 'exists:questions,id'],
            'answers.*.answer' => ['required'],
        ]);

        $questions = $quiz->questions;
        $totalPoints = $questions->sum('points');
        $earnedPoints = 0;

        foreach ($validated['answers'] as $answer) {
            $question = $questions->firstWhere('id', $answer['question_id']);
            if (!$question) continue;

            $correct = $question->correct_answer ?? [];
            $userAnswer = $answer['answer'];

            if ($question->type === 'multiple_choice' || $question->type === 'true_false') {
                if (in_array($userAnswer, $correct)) {
                    $earnedPoints += $question->points;
                }
            }
        }

        $score = $totalPoints > 0 ? round(($earnedPoints / $totalPoints) * 100) : 0;

        $attempt = QuizAttempt::create([
            'user_id' => auth()->id(),
            'quiz_id' => $quiz->id,
            'score' => $score,
            'passed' => $score >= $quiz->passing_score,
            'answers' => $validated['answers'],
            'completed_at' => now(),
        ]);

        return redirect()->route('quizzes.attempts.show', $attempt);
    }

    public function show(QuizAttempt $attempt)
    {
        if ($attempt->user_id !== auth()->id()) abort(403);

        $attempt->load(['quiz.course', 'quiz.questions']);

        return Inertia::render('Quizzes/AttemptDetail', [
            'attempt' => $attempt,
        ]);
    }
}
