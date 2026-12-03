                <a href="{{ route('review.index') }}" class="learner-tool-card">
                    <span class="learner-tool-icon">&#8635;</span>
                    <span class="learner-tool-copy">
                        <strong>{{ __('Daily review') }}</strong>
                        <small>{{ __('Revisit lessons so you never forget them.') }}</small>
                    </span>
                    <span class="learner-tool-count">{{ $reviewsDue }}</span>
                </a>

                <a href="{{ route('notifications.index') }}" class="learner-tool-card">
                    <span class="learner-tool-icon">&#9679;</span>
                    <span class="learner-tool-copy">
                        <strong>{{ __('Notifications') }}</strong>
                        <small>{{ __('Invitations, certificates and updates.') }}</small>
                    </span>
                    <span class="learner-tool-count">{{ $unreadNotifications }}</span>
                </a>

                <a href="{{ route('search') }}" class="learner-tool-card">
                    <span class="learner-tool-icon">&#8981;</span>
                    <span class="learner-tool-copy">
                        <strong>{{ __('Search') }}</strong>
                        <small>{{ __('Courses') }} / {{ __('Lessons') }}</small>
                    </span>
                    <span class="learner-tool-arrow" aria-hidden="true">&rarr;</span>
                </a>

                @if($isTeacher)
                    <a href="{{ route('teacher.courses.index') }}" class="learner-tool-card">
                        <span class="learner-tool-icon">&#9998;</span>
                        <span class="learner-tool-copy">
                            <strong>{{ __('My courses') }}</strong>
                            <small>{{ __('Students, progress and invitations.') }}</small>
                        </span>
                        <span class="learner-tool-arrow" aria-hidden="true">&rarr;</span>
                    </a>
                @endif