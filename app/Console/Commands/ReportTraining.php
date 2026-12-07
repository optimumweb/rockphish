<?php

namespace App\Console\Commands;

use App\Models\Training;
use Illuminate\Console\Command;

class ReportTraining extends Command
{
    protected $signature = 'app:training:report {training : Training UUID}';

    protected $description = 'Produce a training completion report';

    public function handle()
    {
        $training = Training::where('uuid', $this->argument('training'))->first();

        if (! $training) {
            $this->error("No training with UUID '{$this->argument('training')}'");
            return Command::INVALID;
        }

        $passed = collect();
        $completed = collect();   // finished but did not reach pass mark
        $inProgress = collect();
        $notStarted = collect();

        foreach ($training->enrollments as $enrollment) {
            match ($enrollment->status()) {
                'passed' => $passed->push($enrollment),
                'completed' => $completed->push($enrollment),
                'in_progress' => $inProgress->push($enrollment),
                default => $notStarted->push($enrollment),
            };
        }

        $this->line("Training: {$training->title}");
        $this->line("Pass mark: {$training->pass_mark}%");

        $this->section('Passed', $passed, fn ($e) => "{$e->target_email}  ({$e->score}%)");
        $this->section('Completed — not passed', $completed, fn ($e) => "{$e->target_email}  (best {$e->score}%)");
        $this->section('In progress', $inProgress, fn ($e) => $e->target_email);
        $this->section('Not started', $notStarted, fn ($e) => $e->target_email);

        return Command::SUCCESS;
    }

    protected function section(string $title, $items, callable $format): void
    {
        $this->newLine();
        $this->line(str_repeat('-', 40));
        $this->line("{$title} ({$items->count()})");
        $this->line(str_repeat('-', 40));
        foreach ($items as $item) {
            $this->line($format($item));
        }
    }
}
