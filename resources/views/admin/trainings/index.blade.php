<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Trainings</h2>
            <a href="{{ route('admin.trainings.create') }}"
               class="inline-flex items-center px-4 py-2 bg-gray-800 text-white text-sm font-semibold rounded-md hover:bg-gray-700">
                + New training
            </a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @include('admin.partials.flash')

            <div class="bg-white rounded-lg shadow overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            <th class="px-6 py-3">Title</th>
                            <th class="px-6 py-3">Language</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3 text-center">Lessons</th>
                            <th class="px-6 py-3 text-center">Questions</th>
                            <th class="px-6 py-3 text-center">Enrolled</th>
                            <th class="px-6 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($trainings as $training)
                            <tr>
                                <td class="px-6 py-4">
                                    <a href="{{ route('admin.trainings.show', $training) }}" class="font-medium text-gray-900 hover:underline">
                                        {{ $training->title }}
                                    </a>
                                </td>
                                <td class="px-6 py-4 text-gray-600">{{ $training->language }}</td>
                                <td class="px-6 py-4">
                                    @if ($training->is_published)
                                        <span class="inline-flex px-2 py-0.5 rounded-full text-xs bg-green-100 text-green-800">Published</span>
                                    @else
                                        <span class="inline-flex px-2 py-0.5 rounded-full text-xs bg-gray-100 text-gray-600">Draft</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-center text-gray-600">{{ $training->lessons_count }}</td>
                                <td class="px-6 py-4 text-center text-gray-600">{{ $training->questions_count }}</td>
                                <td class="px-6 py-4 text-center text-gray-600">{{ $training->enrollments_count }}</td>
                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('admin.trainings.enrollments.index', $training) }}" class="text-indigo-600 hover:underline text-sm mr-3">Results</a>
                                    <a href="{{ route('admin.trainings.show', $training) }}" class="text-gray-600 hover:underline text-sm">Manage</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="px-6 py-10 text-center text-gray-500">No trainings yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
