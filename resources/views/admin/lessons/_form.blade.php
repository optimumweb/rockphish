@csrf
<div class="space-y-5">
    <div>
        <x-input-label for="title" value="Lesson title" />
        <x-text-input id="title" name="title" type="text" class="mt-1 block w-full"
                      :value="old('title', $lesson->title)" required autofocus />
        <x-input-error :messages="$errors->get('title')" class="mt-1" />
    </div>

    <div>
        <x-input-label for="video_url" value="Video URL (optional)" />
        <x-text-input id="video_url" name="video_url" type="url" class="mt-1 block w-full"
                      :value="old('video_url', $lesson->video_url)" placeholder="https://www.youtube.com/watch?v=..." />
        <p class="mt-1 text-xs text-gray-500">YouTube, Vimeo, or a direct MP4/WebM link. It is embedded above the lesson text.</p>
        <x-input-error :messages="$errors->get('video_url')" class="mt-1" />
    </div>

    <div>
        <x-input-label for="body" value="Lesson content (HTML allowed)" />
        <textarea id="body" name="body" rows="12"
                  class="mt-1 block w-full font-mono text-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('body', $lesson->body) }}</textarea>
        <x-input-error :messages="$errors->get('body')" class="mt-1" />
    </div>

    <div class="w-32">
        <x-input-label for="position" value="Order" />
        <x-text-input id="position" name="position" type="number" class="mt-1 block w-full"
                      :value="old('position', $lesson->position ?? 0)" />
    </div>
</div>
