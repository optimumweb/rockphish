<?php

namespace App\Console\Commands;

use App\Models\Campaign;
use App\Models\Training;
use Illuminate\Console\Command;

class EnrollFailedTargets extends Command
{
    protected $signature = 'app:training:enroll-failed
        {campaign : Campaign UUID}
        {training : Training UUID}
        {--hooked : Enroll everyone who clicked the link, not only those who submitted credentials}';

    protected $description = 'Enroll the targets who failed a phishing campaign into a remedial training';

    public function handle()
    {
        $campaign = Campaign::where('uuid', $this->argument('campaign'))->first();
        if (! $campaign) {
            $this->error("No campaign with UUID '{$this->argument('campaign')}'");
            return Command::INVALID;
        }

        $training = Training::where('uuid', $this->argument('training'))->first();
        if (! $training) {
            $this->error("No training with UUID '{$this->argument('training')}'");
            return Command::INVALID;
        }

        // Default: only those who submitted credentials (the worst failures).
        // With --hooked: anyone who clicked the link.
        $column = $this->option('hooked') ? 'hooked_at' : 'submitted_at';

        $failedEmails = $campaign->emails()->whereNotNull($column)->get();

        if ($failedEmails->isEmpty()) {
            $this->info("No targets failed this campaign by '{$column}'. Nothing to enroll.");
            return Command::SUCCESS;
        }

        $created = 0;
        foreach ($failedEmails as $email) {
            [$enrollment, $wasCreated] = $training->enroll($email->target, [
                'email_id' => $email->id,
            ]);

            if ($wasCreated) {
                $created++;
            }

            $url = route('training.show', $enrollment);
            $tag = $wasCreated ? '<info>new</info>' : '<comment>exists</comment>';
            $this->line("{$tag}  {$email->target}  {$url}");
        }

        $criterion = $this->option('hooked') ? 'clicked the link' : 'submitted credentials';
        $this->newLine();
        $this->info("Enrolled {$created} new target(s) who {$criterion} into '{$training->title}'.");

        return Command::SUCCESS;
    }
}
