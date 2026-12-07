<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\Training;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    /**
     * Completion tracking for a training: who is enrolled and how they did.
     */
    public function index(Training $training)
    {
        $this->authorizeTraining($training);

        $enrollments = $training->enrollments()
            ->orderByRaw('completed_at is null')   // completed first
            ->orderByDesc('completed_at')
            ->orderBy('target_email')
            ->get();

        $stats = [
            'total' => $enrollments->count(),
            'passed' => $enrollments->where('passed', true)->count(),
            'in_progress' => $enrollments->whereNull('completed_at')->whereNotNull('started_at')->count(),
            'not_started' => $enrollments->whereNull('started_at')->count(),
        ];

        return view('admin.enrollments.index', compact('training', 'enrollments', 'stats'));
    }

    /**
     * Enroll one or more targets and generate their unique URLs.
     */
    public function store(Request $request, Training $training)
    {
        $this->authorizeTraining($training);

        $validated = $request->validate([
            'emails' => ['required', 'string'],
        ]);

        // Accept emails separated by commas, semicolons or newlines.
        $emails = preg_split('/[\s,;]+/', $validated['emails'], -1, PREG_SPLIT_NO_EMPTY);

        $created = 0;
        foreach (array_unique($emails) as $email) {
            if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
                continue;
            }

            // Avoid duplicate active enrollments for the same target.
            $exists = $training->enrollments()->where('target_email', $email)->exists();
            if ($exists) {
                continue;
            }

            $training->enrollments()->create(['target_email' => $email]);
            $created++;
        }

        return back()->with('status', "{$created} enrollment(s) created.");
    }

    public function destroy(Training $training, Enrollment $enrollment)
    {
        $this->authorizeTraining($training);
        abort_if($enrollment->training_id !== $training->id, 404);

        $enrollment->delete();

        return back()->with('status', 'Enrollment removed.');
    }

    protected function authorizeTraining(Training $training): void
    {
        abort_if($training->account_id !== auth()->user()->account_id, 403);
    }
}
