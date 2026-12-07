<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Training;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TrainingController extends Controller
{
    public function index()
    {
        $trainings = $this->scope()->withCount('lessons', 'questions', 'enrollments')
            ->orderBy('position')->orderBy('title')->get();

        return view('admin.trainings.index', compact('trainings'));
    }

    public function create()
    {
        return view('admin.trainings.create', ['training' => new Training(['pass_mark' => 70, 'locale' => Training::DEFAULT_LOCALE])]);
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);
        $data['account_id'] = auth()->user()->account_id;

        $training = Training::create($data);

        return redirect()->route('admin.trainings.show', $training)
            ->with('status', 'Training created. Add lessons and quiz questions below.');
    }

    public function show(Training $training)
    {
        $this->authorizeTraining($training);

        $training->load('lessons', 'questions');

        return view('admin.trainings.show', compact('training'));
    }

    public function edit(Training $training)
    {
        $this->authorizeTraining($training);

        return view('admin.trainings.edit', compact('training'));
    }

    public function update(Request $request, Training $training)
    {
        $this->authorizeTraining($training);

        $training->update($this->validateData($request));

        return redirect()->route('admin.trainings.show', $training)->with('status', 'Training updated.');
    }

    public function destroy(Training $training)
    {
        $this->authorizeTraining($training);

        $training->delete();

        return redirect()->route('admin.trainings.index')->with('status', 'Training deleted.');
    }

    public function togglePublish(Training $training)
    {
        $this->authorizeTraining($training);

        $training->update(['is_published' => ! $training->is_published]);

        return back()->with('status', $training->is_published ? 'Training published.' : 'Training unpublished.');
    }

    protected function validateData(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'locale' => ['required', Rule::in(array_keys(Training::LOCALES))],
            'pass_mark' => ['required', 'integer', 'min:0', 'max:100'],
            'position' => ['nullable', 'integer'],
        ]);
    }

    protected function scope()
    {
        return Training::where('account_id', auth()->user()->account_id);
    }

    protected function authorizeTraining(Training $training): void
    {
        abort_if($training->account_id !== auth()->user()->account_id, 403);
    }
}
