@csrf
@php
    // Build the editable choice rows from old input or the existing question,
    // padded to at least 4 rows (max 6).
    $existing = collect(old('choice_text', collect($question->choices ?? [])->pluck('text')->all()));
    $rowCount = max(4, min(6, $existing->count()));
    // Determine which row is currently marked correct.
    $correct = old('correct');
    if ($correct === null) {
        foreach (($question->choices ?? []) as $i => $c) {
            if (! empty($c['is_correct'])) { $correct = $i; break; }
        }
    }
@endphp
<div class="space-y-5">
    <div>
        <x-input-label for="prompt" value="Question" />
        <textarea id="prompt" name="prompt" rows="2" required
                  class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('prompt', $question->prompt) }}</textarea>
        <x-input-error :messages="$errors->get('prompt')" class="mt-1" />
    </div>

    <div>
        <x-input-label value="Answer choices" />
        <p class="text-xs text-gray-500 mb-2">Fill in at least two choices and select the correct one. Empty rows are ignored.</p>
        <div class="space-y-2">
            @for ($i = 0; $i < $rowCount; $i++)
                <div class="flex items-center gap-3">
                    <input type="radio" name="correct" value="{{ $i }}"
                           @checked((string) $correct === (string) $i)
                           class="text-indigo-600 focus:ring-indigo-500" title="Mark as correct answer">
                    <input type="text" name="choice_text[]" value="{{ $existing->get($i) }}"
                           placeholder="Choice {{ $i + 1 }}"
                           class="flex-1 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                </div>
            @endfor
        </div>
        <x-input-error :messages="$errors->get('choice_text')" class="mt-1" />
        <x-input-error :messages="$errors->get('correct')" class="mt-1" />
    </div>

    <div class="w-32">
        <x-input-label for="position" value="Order" />
        <x-text-input id="position" name="position" type="number" class="mt-1 block w-full"
                      :value="old('position', $question->position ?? 0)" />
    </div>
</div>
