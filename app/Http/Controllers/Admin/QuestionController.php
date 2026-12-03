<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Question;
use App\Models\Training;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class QuestionController extends Controller
{
    public function create(Training $training)
    {
        $this->authorizeTraining($training);

        $question = new Question(['position' => ($training->questions()->max('position') ?? 0) + 1]);

        return view('admin.questions.create', compact('training', 'question'));
    }

    public function store(Request $request, Training $training)
    {
        $this->authorizeTraining($training);

        [$data, $choices] = $this->validateData($request);
        $data['choices'] = $choices;

        $training->questions()->create($data);

        return redirect()->route('admin.trainings.show', $training)->with('status', 'Question added.');
    }

    public function edit(Training $training, Question $question)
    {
        $this->authorizeTraining($training);
        $this->authorizeQuestion($training, $question);

        return view('admin.questions.edit', compact('training', 'question'));
    }

    public function update(Request $request, Training $training, Question $question)
    {
        $this->authorizeTraining($training);
        $this->authorizeQuestion($training, $question);

        [$data, $choices] = $this->validateData($request);
        $data['choices'] = $choices;

        $question->update($data);

        return redirect()->route('admin.trainings.show', $training)->with('status', 'Question updated.');
    }

    public function destroy(Training $training, Question $question)
    {
        $this->authorizeTraining($training);
        $this->authorizeQuestion($training, $question);

        $question->delete();

        return redirect()->route('admin.trainings.show', $training)->with('status', 'Question deleted.');
    }

    /**
     * Validate the question and assemble the choices JSON.
     *
     * The form posts `choice_text[]` (parallel arrays) and a single
     * `correct` index naming the right answer.
     *
     * @return array{0: array, 1: array}  [attributes, choices]
     */
    protected function validateData(Request $request): array
    {
        $validated = $request->validate([
            'prompt' => ['required', 'string'],
            'position' => ['nullable', 'integer'],
            'choice_text' => ['required', 'array', 'min:2'],
            'choice_text.*' => ['nullable', 'string', 'max:500'],
            'correct' => ['required', 'integer'],
        ]);

        // Keep only non-empty choices, preserving original indexes so `correct`
        // still lines up, then re-index.
        $choices = [];
        $correctOriginalIndex = (int) $validated['correct'];
        $correctNewIndex = null;

        foreach ($validated['choice_text'] as $i => $text) {
            $text = trim((string) $text);
            if ($text === '') {
                continue;
            }
            if ($i === $correctOriginalIndex) {
                $correctNewIndex = count($choices);
            }
            $choices[] = ['text' => $text, 'is_correct' => false];
        }

        if (count($choices) < 2) {
            throw ValidationException::withMessages(['choice_text' => 'Provide at least two answer choices.']);
        }

        if ($correctNewIndex === null) {
            throw ValidationException::withMessages(['correct' => 'Mark one of the non-empty choices as correct.']);
        }

        $choices[$correctNewIndex]['is_correct'] = true;

        return [
            ['prompt' => $validated['prompt'], 'position' => $validated['position'] ?? 0],
            $choices,
        ];
    }

    protected function authorizeTraining(Training $training): void
    {
        abort_if($training->account_id !== auth()->user()->account_id, 403);
    }

    protected function authorizeQuestion(Training $training, Question $question): void
    {
        abort_if($question->training_id !== $training->id, 404);
    }
}
