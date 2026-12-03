<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LessonQuestion extends Model
{
    protected $fillable = ['lesson_id', 'question', 'question_ar', 'options', 'options_ar', 'correct_index', 'explanation', 'explanation_ar', 'sort_order'];

    protected function casts(): array
    {
        return ['options' => 'array', 'options_ar' => 'array', 'correct_index' => 'integer'];
    }

    public function lesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class);
    }

    public function getDisplayQuestionAttribute(): string
    {
        return localized($this->question, $this->question_ar);
    }

    /** Options in the active language (Arabic only if it has the same number of options). */
    public function getDisplayOptionsAttribute(): array
    {
        $ar = $this->options_ar;

        return app()->getLocale() === 'ar' && is_array($ar) && count($ar) === count($this->options)
            ? $ar
            : $this->options;
    }

    public function getDisplayExplanationAttribute(): ?string
    {
        return localized($this->explanation, $this->explanation_ar);
    }
}
