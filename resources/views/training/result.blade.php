<x-layout :metaTitle="__('Result') . ' · ' . $training->title" :noindex="true" htmlClass="is-training">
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
                        <p class="heading">{{ __('Your score') }}</p>
                        <p class="title is-1 has-text-{{ $passed ? 'success' : 'danger' }}">{{ $score }}%</p>

                        @if (!is_null($correct))
                            <p class="subtitle is-6 has-text-grey">{{ __(':correct of :total correct', ['correct' => $correct, 'total' => $total]) }}</p>
                        @endif

                        @if ($passed)
                            <div class="notification is-success">
                                <p class="title is-5 has-text-white">🎉 {{ __('You passed!') }}</p>
                                <p>{!! __('You\'ve completed :title. Thanks for helping keep everyone safer.', ['title' => '<strong>' . e($training->title) . '</strong>']) !!}</p>
                            </div>
                            <a href="{{ route('training.show', $enrollment) }}" class="button is-light">{{ __('Back to training') }}</a>
                        @else
                            <div class="notification is-warning">
                                <p class="title is-5">{{ __('Not quite — :mark% needed to pass.', ['mark' => $training->pass_mark]) }}</p>
                                <p>{{ __('Review the lessons and try again. There\'s no limit on attempts.') }}</p>
                            </div>
                            <div class="buttons is-centered">
                                <a href="{{ route('training.quiz', $enrollment) }}" class="button is-link">{{ __('Retake the quiz') }}</a>
                                <a href="{{ route('training.show', $enrollment) }}" class="button is-light">{{ __('Review lessons') }}</a>
                            </div>
                        @endif
                    </div>

                </div>
            </div>
        </div>
    </section>
</x-layout>
