<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dashboard</h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            @include('admin.partials.flash')

            {{-- Totals --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-white rounded-lg shadow p-6">
                    <p class="text-sm text-gray-500">Trainings</p>
                    <p class="mt-1 text-3xl font-bold text-gray-900">{{ $totals['trainings'] }}</p>
                </div>
                <div class="bg-white rounded-lg shadow p-6">
                    <p class="text-sm text-gray-500">People enrolled</p>
                    <p class="mt-1 text-3xl font-bold text-gray-900">{{ $totals['enrollments'] }}</p>
                </div>
                <div class="bg-white rounded-lg shadow p-6">
                    <p class="text-sm text-gray-500">Completed &amp; passed</p>
                    <p class="mt-1 text-3xl font-bold text-green-600">{{ $totals['completed'] }}</p>
                </div>
            </div>

            {{-- Trainings list --}}
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="flex items-center justify-between px-6 py-4 border-b">
                    <h3 class="font-semibold text-gray-800">Trainings</h3>
                    <a href="{{ route('admin.trainings.create') }}"
                       class="inline-flex items-center px-4 py-2 bg-gray-800 text-white text-sm font-semibold rounded-md hover:bg-gray-700">
                        + New training
                    </a>
                </div>

                @forelse ($trainings as $training)
                    <div class="flex items-center justify-between px-6 py-4 border-b last:border-b-0">
                        <div>
                            <a href="{{ route('admin.trainings.show', $training) }}" class="font-medium text-gray-900 hover:underline">
                                {{ $training->title }}
                            </a>
                            <div class="mt-1 flex items-center gap-2">
                                @if ($training->is_published)
                                    <span class="inline-flex px-2 py-0.5 rounded-full text-xs bg-green-100 text-green-800">Published</span>
                                @else
                                    <span class="inline-flex px-2 py-0.5 rounded-full text-xs bg-gray-100 text-gray-600">Draft</span>
                                @endif
                                <span class="text-xs text-gray-500">{{ $training->enrollments_count }} enrolled</span>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-2xl font-bold text-gray-900">{{ $training->completed_count }}</p>
                            <p class="text-xs text-gray-500">passed</p>
                        </div>
                    </div>
                @empty
                    <div class="px-6 py-10 text-center text-gray-500">
                        No trainings yet. <a href="{{ route('admin.trainings.create') }}" class="text-indigo-600 hover:underline">Create your first one.</a>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
