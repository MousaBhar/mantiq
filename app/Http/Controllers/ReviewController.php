<?php

namespace App\Http\Controllers;

use App\Models\LessonReview;
use App\Services\ReviewScheduler;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function index(Request $request, ReviewScheduler $scheduler): View
    {
        $user = $request->user();

        return view('review.index', [
            'reviews' => $scheduler->due($user),
            'upcoming' => $user->lessonReviews()
                ->where('due_at', '>', now())
                ->with('lesson.content')
                ->orderBy('due_at')
                ->limit(5)
                ->get(),
        ]);
    }

    public function answer(Request $request, int $review, ReviewScheduler $scheduler): RedirectResponse
    {
        $review = $request->user()->lessonReviews()->findOrFail($review);

        $data = $request->validate(['remembered' => ['required', 'boolean']]);

        $scheduler->answer($review, (bool) $data['remembered']);

        return redirect()->route('review.index')->with('success', 'Saved. See you at the next review.');
    }
}
