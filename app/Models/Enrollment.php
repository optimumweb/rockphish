<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class Enrollment extends Model
{
    use HasFactory,
        SoftDeletes;

    protected $fillable = [
        'training_id',
        'email_id',
        'target_email',
        'target_name',
        'assigned_at',
    ];

    protected $casts = [
        'assigned_at' => 'datetime',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'score' => 'integer',
        'passed' => 'boolean',
        'attempts' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function (self $enrollment) {
            $enrollment->uuid ??= Str::uuid();
            $enrollment->assigned_at ??= now();
        });
    }

    public function __toString()
    {
        return "{$this->uuid}";
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    public function training(): BelongsTo
    {
        return $this->belongsTo(Training::class);
    }

    /**
     * The phishing email this enrollment stems from, if the user was
     * auto-enrolled after failing a campaign.
     */
    public function email(): BelongsTo
    {
        return $this->belongsTo(Email::class);
    }

    public function lessonProgress(): HasMany
    {
        return $this->hasMany(LessonProgress::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Progress
    |--------------------------------------------------------------------------
    */

    public function start(): void
    {
        if (! $this->started_at) {
            $this->started_at = now();
            $this->save();
        }
    }

    public function completedLessonIds(): Collection
    {
        return $this->lessonProgress()
            ->whereNotNull('completed_at')
            ->pluck('lesson_id');
    }

    public function hasCompletedLesson(Lesson $lesson): bool
    {
        return $this->completedLessonIds()->contains($lesson->id);
    }

    public function completeLesson(Lesson $lesson): void
    {
        LessonProgress::updateOrCreate(
            ['enrollment_id' => $this->id, 'lesson_id' => $lesson->id],
            ['completed_at' => now()],
        );
    }

    public function lessonsCompletedCount(): int
    {
        return $this->completedLessonIds()->count();
    }

    public function progressPercent(): int
    {
        $total = $this->training->lessons()->count();

        if ($total === 0) {
            return 0;
        }

        return (int) round($this->lessonsCompletedCount() / $total * 100);
    }

    public function allLessonsComplete(): bool
    {
        $total = $this->training->lessons()->count();

        return $total > 0 && $this->lessonsCompletedCount() >= $total;
    }

    /*
    |--------------------------------------------------------------------------
    | Quiz
    |--------------------------------------------------------------------------
    */

    public function isComplete(): bool
    {
        return $this->completed_at !== null;
    }

    public function hasPassed(): bool
    {
        return (bool) $this->passed;
    }

    /**
     * Grade a quiz submission.
     *
     * @param  array  $answers  map of question id => chosen choice index
     * @return array{correct:int,total:int,score:int,passed:bool}
     */
    public function gradeQuiz(array $answers): array
    {
        $questions = $this->training->questions;
        $total = $questions->count();
        $correct = 0;

        foreach ($questions as $question) {
            $given = $answers[$question->id] ?? null;

            if ($given !== null && $question->isCorrect($given)) {
                $correct++;
            }
        }

        $score = $total > 0 ? (int) round($correct / $total * 100) : 0;
        $passed = $score >= $this->training->pass_mark;

        $this->attempts = $this->attempts + 1;
        $this->started_at ??= now(); // attempting the quiz counts as started

        // Keep the best score across attempts.
        if ($this->score === null || $score > $this->score) {
            $this->score = $score;
        }

        // Once passed, stay passed; record completion on the first pass.
        if ($passed) {
            $this->passed = true;
            $this->completed_at ??= now();
        } elseif ($this->passed === null) {
            $this->passed = false;
        }

        $this->save();

        return [
            'correct' => $correct,
            'total' => $total,
            'score' => $score,
            'passed' => $passed,
        ];
    }

    /**
     * Human-readable status for reporting/dashboard.
     */
    public function status(): string
    {
        return match (true) {
            $this->completed_at !== null && $this->passed => 'passed',
            $this->completed_at !== null => 'completed',
            $this->started_at !== null => 'in_progress',
            default => 'not_started',
        };
    }
}
