@csrf
<div class="space-y-5">
    <div>
        <x-input-label for="title" value="Title" />
        <x-text-input id="title" name="title" type="text" class="mt-1 block w-full"
                      :value="old('title', $training->title)" required autofocus />
        <x-input-error :messages="$errors->get('title')" class="mt-1" />
    </div>

    <div>
        <x-input-label for="description" value="Description" />
        <textarea id="description" name="description" rows="3"
                  class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('description', $training->description) }}</textarea>
        <x-input-error :messages="$errors->get('description')" class="mt-1" />
    </div>

    <div>
        <x-input-label for="locale" value="Language" />
        <select id="locale" name="locale" required
                class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
            @foreach (\App\Models\Training::LOCALES as $code => $label)
                <option value="{{ $code }}" @selected(old('locale', $training->locale ?? \App\Models\Training::DEFAULT_LOCALE) === $code)>{{ $label }}</option>
            @endforeach
        </select>
        <p class="mt-1 text-sm text-gray-500">Learners see the training pages (buttons, quiz, results) in this language. Write the lessons and questions in it too.</p>
        <x-input-error :messages="$errors->get('locale')" class="mt-1" />
    </div>

    <div class="grid grid-cols-2 gap-4">
        <div>
            <x-input-label for="pass_mark" value="Pass mark (%)" />
            <x-text-input id="pass_mark" name="pass_mark" type="number" min="0" max="100" class="mt-1 block w-full"
                          :value="old('pass_mark', $training->pass_mark ?? 70)" required />
            <x-input-error :messages="$errors->get('pass_mark')" class="mt-1" />
        </div>
        <div>
            <x-input-label for="position" value="Order" />
            <x-text-input id="position" name="position" type="number" class="mt-1 block w-full"
                          :value="old('position', $training->position ?? 0)" />
            <x-input-error :messages="$errors->get('position')" class="mt-1" />
        </div>
    </div>
</div>
