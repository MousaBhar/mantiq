<?php

namespace App\Services;

use Illuminate\Support\Collection;

class QuizService
{
    public const PASS_MARK = 10; // out of 20

    /**
     * Grade answers (question id => chosen option index).
     *
     * @param  Collection<int, \App\Models\LessonQuestion>  $questions
     * @param  array<int|string, mixed>  $answers
     * @return array{correct: int, total: int, score: float, detail: array<int, array{picked: ?int, correct: bool}>}
     */
    public function grade(Collection $questions, array $answers): array
    {
        $correct = 0;
        $detail = [];

        foreach ($questions as $question) {
            $picked = isset($answers[$question->id]) ? (int) $answers[$question->id] : null;
            $isCorrect = $picked !== null && $picked === $question->correct_index;
            $correct += $isCorrect ? 1 : 0;
            $detail[$question->id] = ['picked' => $picked, 'correct' => $isCorrect];
        }

        $total = $questions->count();

        return [
            'correct' => $correct,
            'total' => $total,
            'score' => $total > 0 ? round($correct / $total * 20, 1) : 0.0,
            'detail' => $detail,
        ];
    }
}
