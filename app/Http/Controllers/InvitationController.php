<?php

namespace App\Http\Controllers;

use App\Models\CourseInvitation;
use Illuminate\Http\Request;

class InvitationController extends Controller
{
    /**
     * Public link from the invitation email.
     * Guests are sent to sign in first and come back here afterwards.
     */
    public function show(Request $request, string $token)
    {
        $invitation = CourseInvitation::with('content:id,title')->where('token', $token)->first();

        if (!$invitation || !$invitation->isUsable()) {
            return response()->view('invitations.show', ['state' => 'invalid', 'invitation' => null], 410);
        }

        $user = $request->user();

        if (!$user) {
            $request->session()->put('url.intended', route('invitations.show', $token));

            return view('invitations.show', ['state' => 'guest', 'invitation' => $invitation]);
        }

        // The invitation belongs to one email address; a forwarded link must not work.
        if (strcasecmp($user->email, $invitation->email) !== 0) {
            return response()->view('invitations.show', ['state' => 'mismatch', 'invitation' => $invitation], 403);
        }

        $user->courseEnrollments()->firstOrCreate(
            ['content_id' => $invitation->content_id],
            ['enrolled_at' => now()]
        );

        $invitation->update(['accepted_at' => now()]);

        return redirect()
            ->route('learning.show', $invitation->content_id)
            ->with('success', 'You joined the course. Welcome!');
    }
}
