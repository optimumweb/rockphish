<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit question · {{ $training->title }}</h2>
    </x-slot>
    <div class="py-10">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-lg shadow p-6">
                <form method="POST" action="{{ route('admin.trainings.questions.update', [$training, $question]) }}">
                    @method('PUT')
                    @include('admin.questions._form')
                    <div class="mt-6 flex items-center gap-3">
                        <x-primary-button>Save changes</x-primary-button>
                        <a href="{{ route('admin.trainings.show', $training) }}" class="text-gray-600 hover:underline text-sm">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
