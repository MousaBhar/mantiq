<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ReviewScheduler;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Mobile API for the learner's daily routine: reviews and notifications.
 */
class LearnerController extends Controller
{
    public function reviews(Request $request, ReviewScheduler $scheduler): JsonResponse
    {
        return response()->json(
            $scheduler->due($request->user())->map(fn ($r) => [
                'id' => $r->id,
                'lesson_id' => $r->lesson_id,
                'lesson_title' => $r->lesson->title,
                'course_title' => $r->lesson->content?->title,
                'stage' => $r->stage,
                'due_at' => $r->due_at,
            ])->values()
        );
    }

    public function answerReview(Request $request, int $review, ReviewScheduler $scheduler): JsonResponse
    {
        $review = $request->user()->lessonReviews()->findOrFail($review);
        $data = $request->validate(['remembered' => ['required', 'boolean']]);

        $review = $scheduler->answer($review, (bool) $data['remembered']);

        return response()->json(['stage' => $review->stage, 'next_due_at' => $review->due_at]);
    }

    public function notifications(Request $request): JsonResponse
    {
        $user = $request->user();

        return response()->json([
            'unread' => $user->unreadNotifications()->count(),
            'items' => $user->notifications()->limit(30)->get()->map(fn ($n) => [
                'id' => $n->id,
                'title' => $n->data['title'] ?? '',
                'message' => $n->data['message'] ?? '',
                'read' => $n->read_at !== null,
                'created_at' => $n->created_at,
            ]),
        ]);
    }

    public function readNotifications(Request $request): JsonResponse
    {
        $request->user()->unreadNotifications->markAsRead();

        return response()->json(['ok' => true]);
    }
}
