<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $training->title }}</h2>
                <span class="inline-flex px-2 py-0.5 rounded-full text-xs bg-indigo-50 text-indigo-700">{{ $training->language }}</span>
                @if ($training->is_published)
                    <span class="inline-flex px-2 py-0.5 rounded-full text-xs bg-green-100 text-green-800">Published</span>
                @else
                    <span class="inline-flex px-2 py-0.5 rounded-full text-xs bg-gray-100 text-gray-600">Draft</span>
                @endif
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.trainings.enrollments.index', $training) }}"
                   class="px-3 py-2 text-sm rounded-md bg-indigo-600 text-white hover:bg-indigo-500">Results &amp; enrollment</a>
                <a href="{{ route('admin.trainings.edit', $training) }}"
                   class="px-3 py-2 text-sm rounded-md border border-gray-300 text-gray-700 hover:bg-gray-50">Edit</a>
                <form method="POST" action="{{ route('admin.trainings.publish', $training) }}">
                    @csrf @method('PATCH')
                    <button class="px-3 py-2 text-sm rounded-md border border-gray-300 text-gray-700 hover:bg-gray-50">
                        {{ $training->is_published ? 'Unpublish' : 'Publish' }}
                    </button>
                </form>
            </div>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            @include('admin.partials.flash')

            @if (! $training->is_published)
                <div class="rounded-md bg-yellow-50 border border-yellow-200 px-4 py-3 text-sm text-yellow-800">
                    This training is a draft — learners cannot access it until you publish it.
                </div>
            @endif

            @if ($training->description)
                <div class="bg-white rounded-lg shadow p-6 text-gray-700">{!! nl2br(e($training->description)) !!}</div>
            @endif

            {{-- Lessons --}}
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="flex items-center justify-between px-6 py-4 border-b">
                    <h3 class="font-semibold text-gray-800">Lessons ({{ $training->lessons->count() }})</h3>
                    <a href="{{ route('admin.trainings.lessons.create', $training) }}"
                       class="text-sm text-indigo-600 hover:underline">+ Add lesson</a>
                </div>
                @forelse ($training->lessons as $lesson)
                    <div class="flex items-center justify-between px-6 py-3 border-b last:border-b-0">
                        <div class="flex items-center gap-3">
                            <span class="w-7 h-7 flex items-center justify-center rounded-full bg-gray-100 text-xs text-gray-600">{{ $loop->iteration }}</span>
                            <span class="text-gray-900">{{ $lesson->title }}</span>
                            @if ($lesson->video_url)
                                <span class="text-xs px-2 py-0.5 rounded bg-blue-50 text-blue-700">Video</span>
                            @endif
                        </div>
                        <div class="flex items-center gap-3 text-sm">
                            <a href="{{ route('admin.trainings.lessons.edit', [$training, $lesson]) }}" class="text-gray-600 hover:underline">Edit</a>
                            <form method="POST" action="{{ route('admin.trainings.lessons.destroy', [$training, $lesson]) }}"
                                  onsubmit="return confirm('Delete this lesson?')">
                                @csrf @method('DELETE')
                                <button class="text-red-600 hover:underline">Delete</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="px-6 py-8 text-center text-gray-500 text-sm">No lessons yet.</div>
                @endforelse
            </div>

            {{-- Questions --}}
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="flex items-center justify-between px-6 py-4 border-b">
                    <h3 class="font-semibold text-gray-800">Quiz questions ({{ $training->questions->count() }})
                        <span class="font-normal text-gray-400 text-sm">· pass mark {{ $training->pass_mark }}%</span>
                    </h3>
                    <a href="{{ route('admin.trainings.questions.create', $training) }}"
                       class="text-sm text-indigo-600 hover:underline">+ Add question</a>
                </div>
                @forelse ($training->questions as $question)
                    <div class="px-6 py-4 border-b last:border-b-0">
                        <div class="flex items-start justify-between">
                            <p class="font-medium text-gray-900">{{ $loop->iteration }}. {{ $question->prompt }}</p>
                            <div class="flex items-center gap-3 text-sm shrink-0 ml-4">
                                <a href="{{ route('admin.trainings.questions.edit', [$training, $question]) }}" class="text-gray-600 hover:underline">Edit</a>
                                <form method="POST" action="{{ route('admin.trainings.questions.destroy', [$training, $question]) }}"
                                      onsubmit="return confirm('Delete this question?')">
                                    @csrf @method('DELETE')
                                    <button class="text-red-600 hover:underline">Delete</button>
                                </form>
                            </div>
                        </div>
                        <ul class="mt-2 space-y-1 text-sm">
                            @foreach ($question->choices as $choice)
                                <li class="flex items-center gap-2">
                                    @if (!empty($choice['is_correct']))
                                        <span class="text-green-600">✓</span>
                                        <span class="text-green-700 font-medium">{{ $choice['text'] }}</span>
                                    @else
                                        <span class="text-gray-300">○</span>
                                        <span class="text-gray-600">{{ $choice['text'] }}</span>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @empty
                    <div class="px-6 py-8 text-center text-gray-500 text-sm">No questions yet.</div>
                @endforelse
            </div>

            {{-- Danger zone --}}
            <div class="flex justify-end">
                <form method="POST" action="{{ route('admin.trainings.destroy', $training) }}"
                      onsubmit="return confirm('Delete this entire training, its lessons, questions and enrollments?')">
                    @csrf @method('DELETE')
                    <button class="text-sm text-red-600 hover:underline">Delete training</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
