<?php

namespace App\Http\Controllers;

use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\Training;
use Illuminate\Http\Request;

/**
 * Public, no-login training experience.
 *
 * Every action is reached through an Enrollment's unguessable UUID, which
 * doubles as the learner's private access token and the key we track progress
 * against. There is no password: possession of the URL is the credential.
 */
class TrainingController extends Controller
{
    /**
     * Training overview: lessons, progress, and the quiz entry point.
     */
    public function show(Enrollment $enrollment)
    {
        $training = $this->publishedTraining($enrollment);

        $enrollment->start();

        $lessons = $training->lessons;
        $completedIds = $enrollment->completedLessonIds();

        return view('training.show', [
            'enrollment' => $enrollment,
            'training' => $training,
            'lessons' => $lessons,
            'completedIds' => $completedIds,
            'progress' => $enrollment->progressPercent(),
            'allLessonsComplete' => $enrollment->allLessonsComplete(),
        ]);
    }

    /**
     * A single lesson (learning material + optional video).
     */
    public function lesson(Enrollment $enrollment, Lesson $lesson)
    {
        $training = $this->publishedTraining($enrollment);
        $this->assertLessonBelongsToTraining($lesson, $training);

        $enrollment->start();

        $lessons = $training->lessons;
        $position = $lessons->search(fn ($l) => $l->id === $lesson->id);

        return view('training.lesson', [
            'enrollment' => $enrollment,
            'training' => $training,
            'lesson' => $lesson,
            'isComplete' => $enrollment->hasCompletedLesson($lesson),
            'prev' => $position > 0 ? $lessons[$position - 1] : null,
            'next' => $position < $lessons->count() - 1 ? $lessons[$position + 1] : null,
        ]);
    }

    /**
     * Mark a lesson complete, then advance to the next lesson or the overview.
     */
    public function completeLesson(Enrollment $enrollment, Lesson $lesson)
    {
        $training = $this->publishedTraining($enrollment);
        $this->assertLessonBelongsToTraining($lesson, $training);

        $enrollment->completeLesson($lesson);

        $lessons = $training->lessons;
        $position = $lessons->search(fn ($l) => $l->id === $lesson->id);
        $next = $position < $lessons->count() - 1 ? $lessons[$position + 1] : null;

        if ($next) {
            return redirect()->route('training.lesson', [$enrollment, $next]);
        }

        return redirect()->route('training.show', $enrollment)
            ->with('status', __('All lessons complete — you can now take the quiz.'));
    }

    /**
     * Show the quiz.
     */
    public function quiz(Enrollment $enrollment)
    {
        $training = $this->publishedTraining($enrollment);

        $questions = $training->questions;

        abort_if($questions->isEmpty(), 404);

        return view('training.quiz', [
            'enrollment' => $enrollment,
            'training' => $training,
            'questions' => $questions,
        ]);
    }

    /**
     * Grade a quiz submission and record the score against the enrollment.
     */
    public function submitQuiz(Request $request, Enrollment $enrollment)
    {
        $training = $this->publishedTraining($enrollment);

        abort_if($training->questions->isEmpty(), 404);

        $validated = $request->validate([
            'answers' => ['required', 'array'],
            'answers.*' => ['nullable', 'integer'],
        ]);

        // Keys are question ids; cast to int for a reliable lookup in gradeQuiz().
        $answers = [];
        foreach ($validated['answers'] as $questionId => $choiceIndex) {
            $answers[(int) $questionId] = $choiceIndex === null ? null : (int) $choiceIndex;
        }

        $result = $enrollment->gradeQuiz($answers);

        return redirect()->route('training.result', $enrollment)->with('result', $result);
    }

    /**
     * Show the result of the latest attempt (or the stored best score).
     */
    public function result(Enrollment $enrollment)
    {
        $training = $this->publishedTraining($enrollment);

        return view('training.result', [
            'enrollment' => $enrollment,
            'training' => $training,
            // Fresh attempt result if we just came from submitQuiz, else fall
            // back to the stored best score.
            'result' => session('result'),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    protected function publishedTraining(Enrollment $enrollment)
    {
        $training = $enrollment->training;

        abort_if($training === null || ! $training->is_published, 404);

        // Deliver the learner UI in the training's language.
        app()->setLocale($training->locale ?: Training::DEFAULT_LOCALE);

        return $training;
    }

    protected function assertLessonBelongsToTraining(Lesson $lesson, $training): void
    {
        abort_if($lesson->training_id !== $training->id, 404);
    }
}
