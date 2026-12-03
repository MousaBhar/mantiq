<?php

namespace App\Services;

use App\Models\Lesson;
use App\Models\LessonReview;
use App\Models\User;
use Illuminate\Support\Collection;

/**
 * Spaced repetition: a completed lesson returns for review after
 * 1, 3, 7, 14, 30 then every 60 days. Forgetting restarts the ladder.
 */
class ReviewScheduler
{
    public const INTERVALS = [1, 3, 7, 14, 30, 60];

    public function schedule(User $user, Lesson $lesson): LessonReview
    {
        return LessonReview::firstOrCreate(
            ['user_id' => $user->id, 'lesson_id' => $lesson->id],
            ['stage' => 0, 'due_at' => now()->addDays(self::INTERVALS[0])]
        );
    }

    public function answer(LessonReview $review, bool $remembered): LessonReview
    {
        $stage = $remembered
            ? min($review->stage + 1, count(self::INTERVALS) - 1)
            : 0;

        $review->update([
            'stage' => $stage,
            'due_at' => now()->addDays(self::INTERVALS[$stage]),
            'last_reviewed_at' => now(),
        ]);

        return $review;
    }

    /**
     * @return Collection<int, LessonReview>
     */
    public function due(User $user): Collection
    {
        return $user->lessonReviews()
            ->where('due_at', '<=', now())
            ->with('lesson.content')
            ->orderBy('due_at')
            ->get();
    }

    public function dueCount(User $user): int
    {
        return $user->lessonReviews()->where('due_at', '<=', now())->count();
    }
}
