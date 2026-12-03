<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Content;
use App\Models\Lesson;
use App\Models\LessonQuestion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LessonQuestionController extends Controller
{
    public function store(Request $request, Content $content, Lesson $lesson): RedirectResponse
    {
        abort_unless($lesson->content_id === $content->id, 404);

        $data = $request->validate([
            'question' => ['required', 'string', 'max:1000'],
            'options' => ['required', 'array', 'min:2', 'max:6'],
            'options.*' => ['nullable', 'string', 'max:255'],
            'correct_index' => ['required', 'integer', 'min:0', 'max:5'],
            'explanation' => ['nullable', 'string', 'max:2000'],
            'question_ar' => ['nullable', 'string', 'max:1000'],
            'options_ar' => ['nullable', 'array', 'max:6'],
            'options_ar.*' => ['nullable', 'string', 'max:255'],
            'explanation_ar' => ['nullable', 'string', 'max:2000'],
        ]);

        // Keep non-empty options only, remembering which one was correct.
        $correctText = $data['options'][$data['correct_index']] ?? null;
        $options = array_values(array_filter(array_map('trim', $data['options']), fn ($o) => $o !== ''));

        $correct = $correctText !== null ? array_search(trim($correctText), $options, true) : false;

        if (count($options) < 2 || $correct === false) {
            return back()->withInput()->withErrors([
                'options' => 'Enter at least two options and mark a non-empty one as correct.',
            ]);
        }

        $lesson->questions()->create([
            'question' => $data['question'],
            'options' => $options,
            'correct_index' => $correct,
            'explanation' => $data['explanation'] ?? null,
            'question_ar' => $data['question_ar'] ?? null,
            'options_ar' => $this->arabicOptions($data['options_ar'] ?? [], $data['options'], $options),
            'explanation_ar' => $data['explanation_ar'] ?? null,
            'sort_order' => ((int) $lesson->questions()->max('sort_order')) + 1,
        ]);

        return back()->with('success', 'Question added.');
    }

    public function destroy(Content $content, Lesson $lesson, LessonQuestion $question): RedirectResponse
    {
        abort_unless($lesson->content_id === $content->id && $question->lesson_id === $lesson->id, 404);

        $question->delete();

        return back()->with('success', 'Question deleted.');
    }

    /**
     * Keep the Arabic options aligned with the English ones (same count and
     * order); otherwise ignore them so a half-translated question never shows.
     */
    private function arabicOptions(array $arabic, array $rawEnglish, array $cleanEnglish): ?array
    {
        $pairs = [];
        foreach ($rawEnglish as $i => $en) {
            if (trim((string) $en) !== '') {
                $pairs[] = trim((string) ($arabic[$i] ?? ''));
            }
        }

        return count($pairs) === count($cleanEnglish) && ! in_array('', $pairs, true) ? $pairs : null;
    }
}
