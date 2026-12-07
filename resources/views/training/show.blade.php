<x-layout :metaTitle="$training->title" :noindex="true" htmlClass="is-training">
    <section class="section">
        <div class="container">
            <div class="columns is-centered">
                <div class="column is-8">

                    @if (session('status'))
                        <div class="notification is-success is-light">
                            {{ session('status') }}
                        </div>
                    @endif

                    <nav class="breadcrumb is-small" aria-label="breadcrumbs">
                        <ul>
                            <li class="is-active"><a href="#">{{ __('Security Awareness Training') }}</a></li>
                        </ul>
                    </nav>

                    <h1 class="title is-2">{{ $training->title }}</h1>

                    @if ($enrollment->target_name)
                        <p class="subtitle is-6 has-text-grey">
                            {{ __('Assigned to :name', ['name' => $enrollment->target_name]) }}
                        </p>
                    @endif

                    @if ($training->description)
                        <div class="content">{!! nl2br(e($training->description)) !!}</div>
                    @endif

                    @if ($enrollment->isComplete() && $enrollment->passed)
                        <div class="notification is-success">
                            <strong>✓ {{ __('Training complete.') }}</strong> {{ __('You passed with a score of :score%.', ['score' => $enrollment->score]) }}
                        </div>
                    @endif

                    {{-- Progress --}}
                    <div class="block">
                        <div class="level is-mobile mb-1">
                            <div class="level-left"><p class="heading mb-0">{{ __('Your progress') }}</p></div>
                            <div class="level-right"><p class="heading mb-0">{{ $progress }}%</p></div>
                        </div>
                        <progress class="progress is-link" value="{{ $progress }}" max="100">{{ $progress }}%</progress>
                    </div>

                    {{-- Lessons --}}
                    <h2 class="title is-4">{{ __('Lessons') }}</h2>
                    <div class="block">
                        @foreach ($lessons as $i => $lesson)
                            @php $done = $completedIds->contains($lesson->id); @endphp
                            <a href="{{ route('training.lesson', [$enrollment, $lesson]) }}"
                               class="box is-flex is-align-items-center"
                               style="gap:1rem;">
                                <span class="is-flex is-align-items-center is-justify-content-center has-text-weight-bold has-text-white"
                                      style="width:2.5rem;height:2.5rem;border-radius:9999px;flex:0 0 auto;background:{{ $done ? '#48c78e' : '#b5b5b5' }};">
                                    {{ $done ? '✓' : $i + 1 }}
                                </span>
                                <span class="is-flex-grow-1">
                                    <span class="heading mb-0">{{ __('Lesson :number', ['number' => $i + 1]) }}{{ $done ? ' · ' . __('completed') : '' }}</span>
                                    <span class="title is-5">{{ $lesson->title }}</span>
                                </span>
                                @if ($lesson->video_url)
                                    <span class="tag is-light">{{ __('Video') }}</span>
                                @endif
                                <span class="has-text-grey is-size-4">&rsaquo;</span>
                            </a>
                        @endforeach
                    </div>

                    {{-- Quiz --}}
                    @if ($training->questions->isNotEmpty())
                        <h2 class="title is-4">{{ __('Knowledge check') }}</h2>
                        <div class="box">
                            <p class="block">
                                {!! __('Test your knowledge. You need :mark to pass.', ['mark' => '<strong>' . $training->pass_mark . '%</strong>']) !!}
                                {{ __('You can retake the quiz as many times as you need.') }}
                            </p>
                            @unless ($allLessonsComplete)
                                <p class="help">{{ __('Tip: finish all the lessons first for the best chance of passing.') }}</p>
                            @endunless
                            <a href="{{ route('training.quiz', $enrollment) }}" class="button is-link is-medium mt-3">
                                {{ $enrollment->attempts > 0 ? __('Retake the quiz') : __('Start the quiz') }}
                            </a>
                            @if ($enrollment->attempts > 0)
                                <p class="help mt-2">
                                    {{ __('Best score so far:') }} <strong>{{ $enrollment->score }}%</strong>
                                    ({{ $enrollment->passed ? __('passed') : __('not yet passed') }})
                                </p>
                            @endif
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </section>

    <footer class="section">
        <div class="content is-size-7 has-text-centered has-text-grey">
            {{ __('Security awareness training powered by Rockphish') }}
        </div>
    </footer>
</x-layout>
