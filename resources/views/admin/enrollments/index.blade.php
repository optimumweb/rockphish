<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Results · {{ $training->title }}
            </h2>
            <a href="{{ route('admin.trainings.show', $training) }}"
               class="text-sm text-gray-600 hover:underline">← Back to training</a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            @include('admin.partials.flash')

            {{-- Stats --}}
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                <div class="bg-white rounded-lg shadow p-5">
                    <p class="text-sm text-gray-500">Enrolled</p>
                    <p class="mt-1 text-2xl font-bold text-gray-900">{{ $stats['total'] }}</p>
                </div>
                <div class="bg-white rounded-lg shadow p-5">
                    <p class="text-sm text-gray-500">Passed</p>
                    <p class="mt-1 text-2xl font-bold text-green-600">{{ $stats['passed'] }}</p>
                </div>
                <div class="bg-white rounded-lg shadow p-5">
                    <p class="text-sm text-gray-500">In progress</p>
                    <p class="mt-1 text-2xl font-bold text-yellow-600">{{ $stats['in_progress'] }}</p>
                </div>
                <div class="bg-white rounded-lg shadow p-5">
                    <p class="text-sm text-gray-500">Not started</p>
                    <p class="mt-1 text-2xl font-bold text-gray-400">{{ $stats['not_started'] }}</p>
                </div>
            </div>

            {{-- Enroll people --}}
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold text-gray-800 mb-2">Enroll people</h3>
                <p class="text-sm text-gray-500 mb-3">
                    Add email addresses (separated by commas, spaces or new lines). Each person gets a unique link —
                    no login required. Share it with them to track their progress.
                </p>
                <form method="POST" action="{{ route('admin.trainings.enrollments.store', $training) }}">
                    @csrf
                    <textarea name="emails" rows="2" required placeholder="alice@acme.com, bob@acme.com"
                              class="block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('emails') }}</textarea>
                    <x-input-error :messages="$errors->get('emails')" class="mt-1" />
                    <div class="mt-3"><x-primary-button>Enroll</x-primary-button></div>
                </form>
            </div>

            {{-- Tracking table --}}
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50">
                            <tr class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                <th class="px-4 py-3">Person</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3 text-center">Score</th>
                                <th class="px-4 py-3 text-center">Attempts</th>
                                <th class="px-4 py-3">Completed</th>
                                <th class="px-4 py-3">Unique link</th>
                                <th class="px-4 py-3"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($enrollments as $enrollment)
                                @php $url = route('training.show', $enrollment); @endphp
                                <tr>
                                    <td class="px-4 py-3">
                                        <div class="text-gray-900">{{ $enrollment->target_email }}</div>
                                        @if ($enrollment->email)
                                            <div class="text-xs text-gray-400">from phishing campaign</div>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3">
                                        @switch($enrollment->status())
                                            @case('passed')
                                                <span class="inline-flex px-2 py-0.5 rounded-full text-xs bg-green-100 text-green-800">Passed</span>
                                                @break
                                            @case('completed')
                                                <span class="inline-flex px-2 py-0.5 rounded-full text-xs bg-orange-100 text-orange-800">Completed (not passed)</span>
                                                @break
                                            @case('in_progress')
                                                <span class="inline-flex px-2 py-0.5 rounded-full text-xs bg-yellow-100 text-yellow-800">In progress</span>
                                                @break
                                            @default
                                                <span class="inline-flex px-2 py-0.5 rounded-full text-xs bg-gray-100 text-gray-500">Not started</span>
                                        @endswitch
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        {{ is_null($enrollment->score) ? '—' : $enrollment->score . '%' }}
                                    </td>
                                    <td class="px-4 py-3 text-center text-gray-600">{{ $enrollment->attempts }}</td>
                                    <td class="px-4 py-3 text-gray-600">
                                        {{ $enrollment->completed_at?->format('Y-m-d') ?? '—' }}
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="flex items-center gap-2">
                                            <input type="text" readonly value="{{ $url }}"
                                                   class="w-48 text-xs border-gray-200 bg-gray-50 rounded px-2 py-1"
                                                   onfocus="this.select()">
                                            <button type="button" class="text-xs text-indigo-600 hover:underline"
                                                    onclick="navigator.clipboard.writeText('{{ $url }}')">Copy</button>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 text-right">
                                        <form method="POST" action="{{ route('admin.trainings.enrollments.destroy', [$training, $enrollment]) }}"
                                              onsubmit="return confirm('Remove this enrollment?')">
                                            @csrf @method('DELETE')
                                            <button class="text-xs text-red-600 hover:underline">Remove</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="px-4 py-10 text-center text-gray-500">No one enrolled yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
