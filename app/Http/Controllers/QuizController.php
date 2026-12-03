<?php

namespace App\Http\Controllers;

use App\Models\Lesson;
use App\Models\QuizAttempt;
use App\Services\ContentAccess;
use App\Services\QuizService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class QuizController extends Controller
{
    public function show(Request $request, Lesson $lesson, ContentAccess $access): View
    {
        $lesson->load('content');
        abort_unless($access->canViewLesson($request->user(), $lesson), 403);

        $questions = $lesson->questions;
        abort_if($questions->isEmpty(), 404);

        return view('quiz.show', [
            'lesson' => $lesson,
            'questions' => $questions,
            'lastAttempt' => $request->user()->quizAttempts()
                ->where('lesson_id', $lesson->id)->latest()->first(),
        ]);
    }

    public function submit(Request $request, Lesson $lesson, ContentAccess $access, QuizService $quiz): RedirectResponse
    {
        $lesson->load('content');
        abort_unless($access->canViewLesson($request->user(), $lesson), 403);

        $questions = $lesson->questions;
        abort_if($questions->isEmpty(), 404);

        $request->validate([
            'answers' => ['required', 'array'],
            'answers.*' => ['integer', 'min:0', 'max:9'],
        ]);

        $result = $quiz->grade($questions, $request->input('answers', []));

        $attempt = $request->user()->quizAttempts()->create([
            'lesson_id' => $lesson->id,
            'correct' => $result['correct'],
            'total' => $result['total'],
            'score' => $result['score'],
            'answers' => $result['detail'],
        ]);

        return redirect()->route('quiz.attempt', $attempt);
    }

    public function attempt(Request $request, int $attempt): View
    {
        $attempt = $request->user()->quizAttempts()->with('lesson.content')->findOrFail($attempt);

        return view('quiz.result', [
            'attempt' => $attempt,
            'questions' => $attempt->lesson->questions,
            'passMark' => QuizService::PASS_MARK,
        ]);
    }
}
