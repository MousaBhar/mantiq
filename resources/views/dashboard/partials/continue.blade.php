{{-- Continue learning: enrolled courses and learner progress --}}
<section class="learner-section learner-continue-section" aria-labelledby="continue-learning-title">
    <div class="learner-section-heading">
        <div>
            <span class="learner-section-kicker">PICK UP WHERE YOU LEFT OFF</span>
            <h2 id="continue-learning-title">Continue learning</h2>
            <p>Your enrolled learning paths, all in one place.</p>
        </div>
    </div>

    @if($continueLearning->isNotEmpty())
        <div class="learner-continue-grid">
            @foreach($continueLearning as $item)
                <a href="{{ route('learning.show', $item->content) }}" class="learner-continue-card">
                    <span class="learner-continue-label">IN PROGRESS</span>
                    <strong dir="auto">{{ $item->content->title }}</strong>
                    <span class="learner-progress-track" role="progressbar"
                          aria-valuenow="{{ $item->percent }}" aria-valuemin="0" aria-valuemax="100"
                          aria-label="Course progress">
                        <span style="width: {{ $item->percent }}%"></span>
                    </span>
                    <span class="learner-progress-meta">
                        <span>{{ $item->done }} of {{ $item->total }} lessons</span>
                        <strong>{{ $item->percent }}%</strong>
                    </span>
                    <span class="learner-continue-link">Continue course <span aria-hidden="true">→</span></span>
                </a>
            @endforeach
        </div>
    @else
        <div class="learner-empty-continue">
            <span class="learner-empty-icon" aria-hidden="true">✦</span>
            <div>
                <strong>Your learning journey starts here</strong>
                <p>You have not enrolled in a course yet. Explore the learning paths and choose what interests you.</p>
            </div>
            <a href="#learning-paths">Browse learning paths <span aria-hidden="true">→</span></a>
        </div>
    @endif
</section>
