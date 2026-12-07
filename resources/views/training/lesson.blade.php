<x-layout :metaTitle="$lesson->title" :noindex="true" htmlClass="is-training">
    <section class="section">
        <div class="container">
            <div class="columns is-centered">
                <div class="column is-8">

                    <nav class="breadcrumb is-small" aria-label="breadcrumbs">
                        <ul>
                            <li><a href="{{ route('training.show', $enrollment) }}">{{ $training->title }}</a></li>
                            <li class="is-active"><a href="#">{{ $lesson->title }}</a></li>
                        </ul>
                    </nav>

                    <h1 class="title is-2">{{ $lesson->title }}</h1>

                    @if ($isComplete)
                        <span class="tag is-success is-light mb-4">✓ {{ __('Completed') }}</span>
                    @endif

                    @if ($lesson->embed_url)
                        <div class="block">
                            @if (preg_match('~\.(mp4|webm|ogg)(\?|$)~i', $lesson->embed_url))
                                <video controls style="width:100%;border-radius:8px;">
                                    <source src="{{ $lesson->embed_url }}">
                                    {{ __('Your browser does not support the video tag.') }}
                                </video>
                            @else
                                <figure class="image is-16by9">
                                    <iframe class="has-ratio" src="{{ $lesson->embed_url }}"
                                            width="640" height="360" frameborder="0"
                                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                            allowfullscreen></iframe>
                                </figure>
                            @endif
                        </div>
                    @endif

                    @if ($lesson->body)
                        <div class="content is-medium">{!! $lesson->body !!}</div>
                    @endif

                    <hr>

                    <div class="level is-mobile">
                        <div class="level-left">
                            @if ($prev)
                                <a href="{{ route('training.lesson', [$enrollment, $prev]) }}" class="button is-light">
                                    &lsaquo; {{ __('Previous') }}
                                </a>
                            @else
                                <a href="{{ route('training.show', $enrollment) }}" class="button is-light">
                                    &lsaquo; {{ __('Overview') }}
                                </a>
                            @endif
                        </div>
                        <div class="level-right">
                            <form method="POST" action="{{ route('training.lesson.complete', [$enrollment, $lesson]) }}">
                                @csrf
                                <button type="submit" class="button is-link">
                                    @if ($next)
                                        {{ __('Mark complete & continue') }} &rsaquo;
                                    @else
                                        {{ __('Mark complete & finish') }}
                                    @endif
                                </button>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>
</x-layout>
