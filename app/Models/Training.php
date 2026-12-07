<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Training extends Model
{
    use HasFactory,
        SoftDeletes;

    /**
     * Languages a training can be delivered in, keyed by locale code.
     * Labels are each language's own name, so they read correctly in any UI.
     */
    public const LOCALES = [
        'en' => 'English',
        'fr' => 'Français',
    ];

    public const DEFAULT_LOCALE = 'en';

    protected $fillable = [
        'account_id',
        'title',
        'description',
        'locale',
        'pass_mark',
        'is_published',
        'position',
    ];

    protected $casts = [
        'pass_mark' => 'integer',
        'is_published' => 'boolean',
        'position' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function (self $training) {
            $training->uuid ??= Str::uuid();
            $training->locale ??= self::DEFAULT_LOCALE;
        });
    }

    /**
     * Human-readable name of the training's language.
     */
    public function getLanguageAttribute(): string
    {
        return self::LOCALES[$this->locale] ?? $this->locale;
    }

    public function __toString()
    {
        return "{$this->uuid}";
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class);
    }

    public function lessons(): HasMany
    {
        return $this->hasMany(Lesson::class)->orderBy('position');
    }

    public function questions(): HasMany
    {
        return $this->hasMany(Question::class)->orderBy('position');
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    /**
     * Enroll a target by email, reusing an existing enrollment if one exists
     * so a person is never double-enrolled in the same training.
     *
     * @return array{0: Enrollment, 1: bool}  [enrollment, wasCreated]
     */
    public function enroll(string $email, array $attributes = []): array
    {
        $existing = $this->enrollments()->where('target_email', $email)->first();

        if ($existing) {
            return [$existing, false];
        }

        $enrollment = $this->enrollments()->create(array_merge(
            ['target_email' => $email],
            $attributes,
        ));

        return [$enrollment, true];
    }
}
