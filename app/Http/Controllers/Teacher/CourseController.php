<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Content;
use App\Models\CourseInvitation;
use App\Models\LessonProgress;
use App\Models\QuizAttempt;
use App\Models\User;
use App\Notifications\CourseInvitationReceived;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * Teacher area: students, progress and invitations for the courses
 * a teacher is responsible for (admins can see every course).
 */
class CourseController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorizeTeacher($request);

        $query = $request->user()->isAdmin()
            ? Content::where('type', 'course')
            : $request->user()->taughtCourses()->where('type', 'course');

        return view('teacher.index', [
            'courses' => $query->withCount(['lessons', 'courseEnrollments'])->latest()->get(),
        ]);
    }

    public function show(Request $request, Content $content): View
    {
        $this->authorizeCourse($request, $content);

        $lessonIds = $content->lessons()->pluck('id');
        $totalLessons = $lessonIds->count();

        $completed = LessonProgress::whereIn('lesson_id', $lessonIds)
            ->whereNotNull('completed_at')
            ->selectRaw('user_id, count(*) as c')
            ->groupBy('user_id')
            ->pluck('c', 'user_id');

        $averages = QuizAttempt::whereIn('lesson_id', $lessonIds)
            ->selectRaw('user_id, avg(score) as s')
            ->groupBy('user_id')
            ->pluck('s', 'user_id');

        $students = $content->courseEnrollments()
            ->with('user:id,name,email')
            ->latest('enrolled_at')
            ->get()
            ->filter(fn ($e) => $e->user)
            ->map(fn ($e) => (object) [
                'user' => $e->user,
                'enrolled_at' => $e->enrolled_at,
                'done' => (int) ($completed[$e->user_id] ?? 0),
                'percent' => $totalLessons ? (int) round(($completed[$e->user_id] ?? 0) / $totalLessons * 100) : 0,
                'average' => isset($averages[$e->user_id]) ? round((float) $averages[$e->user_id], 1) : null,
            ]);

        return view('teacher.show', [
            'content' => $content,
            'students' => $students,
            'totalLessons' => $totalLessons,
            'invitations' => $content->invitations()->whereNull('accepted_at')->latest()->get(),
        ]);
    }

    public function invite(Request $request, Content $content): RedirectResponse
    {
        $this->authorizeCourse($request, $content);

        $data = $request->validate(['emails' => ['required', 'string', 'max:4000']]);

        $emails = collect(preg_split('/[\s,;]+/', $data['emails'], -1, PREG_SPLIT_NO_EMPTY))
            ->map(fn ($e) => Str::lower(trim($e)))
            ->filter(fn ($e) => filter_var($e, FILTER_VALIDATE_EMAIL))
            ->unique()
            ->take(50);

        abort_if($emails->isEmpty(), 422, 'No valid email address found.');

        $enrolledEmails = $content->courseEnrollments()->with('user:id,email')->get()
            ->pluck('user.email')->filter()->map(fn ($e) => Str::lower($e));

        $sent = 0;

        foreach ($emails->diff($enrolledEmails) as $email) {
            $invitation = CourseInvitation::updateOrCreate(
                ['content_id' => $content->id, 'email' => $email],
                [
                    'invited_by' => $request->user()->id,
                    'token' => Str::random(48),
                    'expires_at' => now()->addDays(14),
                    'accepted_at' => null,
                ]
            );

            $invitation->setRelation('content', $content);

            $existing = User::where('email', $email)->first();
            $existing
                ? $existing->notify(new CourseInvitationReceived($invitation))
                : Notification::route('mail', $email)->notify(new CourseInvitationReceived($invitation));

            $sent++;
        }

        return back()->with('success', "{$sent} invitation(s) sent.");
    }

    private function authorizeTeacher(Request $request): void
    {
        $user = $request->user();

        abort_unless($user->isAdmin() || $user->isTeacher(), 403);
    }

    private function authorizeCourse(Request $request, Content $content): void
    {
        $this->authorizeTeacher($request);

        abort_unless(
            $content->type === 'course'
            && ($request->user()->isAdmin() || $content->instructor_id === $request->user()->id),
            403
        );
    }
}
