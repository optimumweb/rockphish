<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Question extends Model
{
    use HasFactory,
        SoftDeletes;

    protected $fillable = [
        'training_id',
        'prompt',
        'choices',
        'position',
    ];

    protected $casts = [
        // [ ['text' => '...', 'is_correct' => bool], ... ]
        'choices' => 'array',
        'position' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function (self $question) {
            $question->uuid ??= Str::uuid();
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
     * The index of the correct choice, or null if none is flagged.
     */
    public function correctIndex(): ?int
    {
        foreach ($this->choices ?? [] as $i => $choice) {
            if (! empty($choice['is_correct'])) {
                return $i;
            }
        }

        return null;
    }

    /**
     * Is the given (0-based) choice index the correct answer?
     */
    public function isCorrect($index): bool
    {
        $correct = $this->correctIndex();

        return $correct !== null && (int) $index === $correct;
    }
}
