<x-layout :metaTitle="__('Quiz') . ' · ' . $training->title" :noindex="true" htmlClass="is-training">
    <section class="section">
        <div class="container">
            <div class="columns is-centered">
                <div class="column is-8">

                    <nav class="breadcrumb is-small" aria-label="breadcrumbs">
                        <ul>
                            <li><a href="{{ route('training.show', $enrollment) }}">{{ $training->title }}</a></li>
                            <li class="is-active"><a href="#">{{ __('Quiz') }}</a></li>
                        </ul>
                    </nav>

                    <h1 class="title is-2">{{ __('Knowledge check') }}</h1>
                    <p class="subtitle is-6 has-text-grey">
                        {{ __('Answer all :count questions. You need :mark% to pass.', ['count' => $questions->count(), 'mark' => $training->pass_mark]) }}
                    </p>

                    @if ($errors->any())
                        <div class="notification is-danger is-light">
                            {{ __('Please answer every question before submitting.') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('training.quiz.submit', $enrollment) }}">
                        @csrf

                        @foreach ($questions as $i => $question)
                            <div class="box">
                                <p class="title is-5">{{ $i + 1 }}. {{ $question->prompt }}</p>
                                <div class="control">
                                    @foreach ($question->choices as $index => $choice)
                                        <label class="radio is-block py-2"
                                               style="display:block;padding:.4rem .2rem;">
                                            <input type="radio"
                                                   name="answers[{{ $question->id }}]"
                                                   value="{{ $index }}"
                                                   required>
                                            {{ $choice['text'] }}
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach

                        <div class="field mt-5">
                            <button type="submit" class="button is-link is-medium">{{ __('Submit answers') }}</button>
                            <a href="{{ route('training.show', $enrollment) }}" class="button is-light is-medium">{{ __('Cancel') }}</a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </section>
</x-layout>
