<?php

namespace App\Console\Commands;

use App\Models\Training;
use Illuminate\Console\Command;

class EnrollTraining extends Command
{
    protected $signature = 'app:training:enroll {training : Training UUID} {emails* : One or more target emails}';

    protected $description = 'Enroll one or more targets into a training and print their unique URLs';

    public function handle()
    {
        $training = Training::where('uuid', $this->argument('training'))->first();

        if (! $training) {
            $this->error("No training with UUID '{$this->argument('training')}'");
            return Command::INVALID;
        }

        foreach ($this->argument('emails') as $email) {
            if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $this->warn("Skipped invalid email: {$email}");
                continue;
            }

            [$enrollment, $created] = $training->enroll($email);

            $url = route('training.show', $enrollment);
            $tag = $created ? '<info>new</info>' : '<comment>exists</comment>';
            $this->line("{$tag}  {$email}  {$url}");
        }

        return Command::SUCCESS;
    }
}
