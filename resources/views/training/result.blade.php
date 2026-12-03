<x-layout :metaTitle="'Result · ' . $training->title" :noindex="true">
    <section class="section">
        <div class="container">
            <div class="columns is-centered">
                <div class="column is-6 has-text-centered">

                    @php
                        // Prefer the just-submitted attempt; fall back to the stored best.
                        $score = $result['score'] ?? $enrollment->score;
                        $passed = $result['passed'] ?? $enrollment->passed;
                        $correct = $result['correct'] ?? null;
                        $total = $result['total'] ?? $training->questions->count();
                    @endphp

                    <div class="box">
                        <p class="heading">Your score</p>
                        <p class="title is-1 has-text-{{ $passed ? 'success' : 'danger' }}">{{ $score }}%</p>

                        @if (!is_null($correct))
                            <p class="subtitle is-6 has-text-grey">{{ $correct }} of {{ $total }} correct</p>
                        @endif

                        @if ($passed)
                            <div class="notification is-success">
                                <p class="title is-5 has-text-white">🎉 You passed!</p>
                                <p>You've completed <strong>{{ $training->title }}</strong>. Thanks for helping keep everyone safer.</p>
                            </div>
                            <a href="{{ route('training.show', $enrollment) }}" class="button is-light">Back to training</a>
                        @else
                            <div class="notification is-warning">
                                <p class="title is-5">Not quite — {{ $training->pass_mark }}% needed to pass.</p>
                                <p>Review the lessons and try again. There's no limit on attempts.</p>
                            </div>
                            <div class="buttons is-centered">
                                <a href="{{ route('training.quiz', $enrollment) }}" class="button is-link">Retake the quiz</a>
                                <a href="{{ route('training.show', $enrollment) }}" class="button is-light">Review lessons</a>
                            </div>
                        @endif
                    </div>

                </div>
            </div>
        </div>
    </section>
</x-layout>
