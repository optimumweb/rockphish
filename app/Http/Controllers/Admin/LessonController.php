<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lesson;
use App\Models\Training;
use Illuminate\Http\Request;

class LessonController extends Controller
{
    public function create(Training $training)
    {
        $this->authorizeTraining($training);

        $lesson = new Lesson(['position' => ($training->lessons()->max('position') ?? 0) + 1]);

        return view('admin.lessons.create', compact('training', 'lesson'));
    }

    public function store(Request $request, Training $training)
    {
        $this->authorizeTraining($training);

        $training->lessons()->create($this->validateData($request));

        return redirect()->route('admin.trainings.show', $training)->with('status', 'Lesson added.');
    }

    public function edit(Training $training, Lesson $lesson)
    {
        $this->authorizeTraining($training);
        $this->authorizeLesson($training, $lesson);

        return view('admin.lessons.edit', compact('training', 'lesson'));
    }

    public function update(Request $request, Training $training, Lesson $lesson)
    {
        $this->authorizeTraining($training);
        $this->authorizeLesson($training, $lesson);

        $lesson->update($this->validateData($request));

        return redirect()->route('admin.trainings.show', $training)->with('status', 'Lesson updated.');
    }

    public function destroy(Training $training, Lesson $lesson)
    {
        $this->authorizeTraining($training);
        $this->authorizeLesson($training, $lesson);

        $lesson->delete();

        return redirect()->route('admin.trainings.show', $training)->with('status', 'Lesson deleted.');
    }

    protected function validateData(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'body' => ['nullable', 'string'],
            'video_url' => ['nullable', 'url', 'max:2048'],
            'position' => ['nullable', 'integer'],
        ]);
    }

    protected function authorizeTraining(Training $training): void
    {
        abort_if($training->account_id !== auth()->user()->account_id, 403);
    }

    protected function authorizeLesson(Training $training, Lesson $lesson): void
    {
        abort_if($lesson->training_id !== $training->id, 404);
    }
}
