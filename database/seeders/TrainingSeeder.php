<?php

namespace Database\Seeders;

use App\Models\Account;
use App\Models\Lesson;
use App\Models\Question;
use App\Models\Training;
use Illuminate\Database\Seeder;

class TrainingSeeder extends Seeder
{
    /**
     * Seed a starter "Phishing Awareness" training with lessons and a quiz.
     */
    public function run(): void
    {
        $account = Account::firstOrCreate(['name' => 'Rockphish']);

        $training = Training::updateOrCreate(
            ['account_id' => $account->id, 'title' => 'Phishing Awareness Essentials'],
            [
                'description' => 'Learn to recognise phishing emails and fake login pages, and how to respond when you spot one. Complete the lessons, then pass the quiz.',
                'pass_mark' => 70,
                'is_published' => true,
                'position' => 1,
            ],
        );

        // Reset child content so re-seeding is deterministic.
        $training->lessons()->forceDelete();
        $training->questions()->forceDelete();

        $lessons = [
            [
                'title' => 'What is phishing?',
                'body' => '<p>Phishing is a type of social-engineering attack where criminals impersonate a trusted person or organisation to trick you into revealing sensitive information such as passwords, or into clicking a malicious link.</p><p>Phishing most often arrives by <strong>email</strong>, but can also come via text message (smishing), phone calls (vishing), or chat apps.</p><ul><li>The goal is usually to steal credentials or money.</li><li>Attacks often create a sense of <em>urgency</em> or fear.</li><li>A single click can compromise an entire organisation.</li></ul>',
                'video_url' => 'https://www.youtube.com/watch?v=Y7zNlEMDmI4',
                'position' => 1,
            ],
            [
                'title' => 'Spotting the red flags',
                'body' => '<p>Before you click or reply, slow down and look for these warning signs:</p><ul><li><strong>Mismatched sender address</strong> — the display name looks right but the real address is odd.</li><li><strong>Unexpected urgency</strong> — "Your account will be closed in 24 hours!"</li><li><strong>Generic greetings</strong> — "Dear user" instead of your name.</li><li><strong>Suspicious links</strong> — hover to preview the real destination before clicking.</li><li><strong>Requests for credentials</strong> — legitimate services never ask you to confirm your password by email.</li><li><strong>Spelling and grammar</strong> mistakes.</li></ul>',
                'video_url' => null,
                'position' => 2,
            ],
            [
                'title' => 'Fake login pages',
                'body' => '<p>Even a convincing email is only the bait. The trap is often a <strong>fake login page</strong> that looks identical to a real one (for example, a Microsoft or Google sign-in).</p><p>Protect yourself:</p><ul><li>Check the address bar — is the domain exactly right?</li><li>Never enter your password on a page you reached by clicking an email link. Navigate to the site yourself instead.</li><li>Use a password manager — it will refuse to autofill on a look-alike domain.</li><li>Enable multi-factor authentication (MFA) so a stolen password alone is not enough.</li></ul>',
                'video_url' => null,
                'position' => 3,
            ],
            [
                'title' => 'What to do if you clicked',
                'body' => '<p>Mistakes happen. If you think you fell for a phishing attempt:</p><ol><li><strong>Don\'t panic, act fast.</strong> Change your password immediately from a trusted device.</li><li><strong>Report it</strong> to your IT or security team right away — speed limits the damage.</li><li><strong>Enable MFA</strong> if you haven\'t already.</li><li><strong>Watch for follow-up</strong> — attackers may use your account to target colleagues.</li></ol><p>Reporting quickly is the single most helpful thing you can do.</p>',
                'video_url' => null,
                'position' => 4,
            ],
        ];

        foreach ($lessons as $lesson) {
            $training->lessons()->create($lesson);
        }

        $questions = [
            [
                'prompt' => 'Which of the following is a common red flag of a phishing email?',
                'choices' => [
                    ['text' => 'A personalised greeting using your full name', 'is_correct' => false],
                    ['text' => 'An urgent threat that your account will be closed unless you act now', 'is_correct' => true],
                    ['text' => 'A message from a colleague you email every day', 'is_correct' => false],
                    ['text' => 'A newsletter you subscribed to', 'is_correct' => false],
                ],
                'position' => 1,
            ],
            [
                'prompt' => 'You receive an email from "IT Support" asking you to confirm your password by clicking a link. What should you do?',
                'choices' => [
                    ['text' => 'Click the link and enter your password to be safe', 'is_correct' => false],
                    ['text' => 'Reply with your password so they can verify it', 'is_correct' => false],
                    ['text' => 'Do not click; report the email to your security team', 'is_correct' => true],
                    ['text' => 'Forward it to all your colleagues as a warning', 'is_correct' => false],
                ],
                'position' => 2,
            ],
            [
                'prompt' => 'Before clicking a link in an email, the safest habit is to:',
                'choices' => [
                    ['text' => 'Hover over it to preview the real destination URL', 'is_correct' => true],
                    ['text' => 'Click it quickly before it expires', 'is_correct' => false],
                    ['text' => 'Trust it if the email has a company logo', 'is_correct' => false],
                    ['text' => 'Open it on your phone instead of your computer', 'is_correct' => false],
                ],
                'position' => 3,
            ],
            [
                'prompt' => 'What protects your account even if your password is stolen on a fake login page?',
                'choices' => [
                    ['text' => 'Using the same password everywhere so it is easy to remember', 'is_correct' => false],
                    ['text' => 'Multi-factor authentication (MFA)', 'is_correct' => true],
                    ['text' => 'Logging out of the website', 'is_correct' => false],
                    ['text' => 'Clearing your browser history', 'is_correct' => false],
                ],
                'position' => 4,
            ],
            [
                'prompt' => 'If you realise you entered your credentials on a phishing page, the FIRST thing to do is:',
                'choices' => [
                    ['text' => 'Ignore it and hope nothing happens', 'is_correct' => false],
                    ['text' => 'Change your password and report it to IT/security immediately', 'is_correct' => true],
                    ['text' => 'Delete the email so no one finds out', 'is_correct' => false],
                    ['text' => 'Turn off your computer for the day', 'is_correct' => false],
                ],
                'position' => 5,
            ],
        ];

        foreach ($questions as $question) {
            $training->questions()->create($question);
        }

        $this->command?->info("Training ready: {$training->title} ({$training->uuid})");
    }
}
