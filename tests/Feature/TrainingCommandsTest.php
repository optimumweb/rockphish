<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\Campaign;
use App\Models\Training;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TrainingCommandsTest extends TestCase
{
    use RefreshDatabase;

    protected function training(): Training
    {
        $account = Account::factory()->create();

        return Training::create([
            'account_id' => $account->id, 'title' => 'Remedial', 'pass_mark' => 70, 'is_published' => true,
        ]);
    }

    public function test_enroll_command_creates_enrollment(): void
    {
        $training = $this->training();

        $this->artisan('app:training:enroll', [
            'training' => $training->uuid,
            'emails' => ['alice@acme.com', 'bob@acme.com'],
        ])->assertSuccessful();

        $this->assertEquals(2, $training->enrollments()->count());
    }

    public function test_enroll_failed_enrolls_only_submitters_by_default(): void
    {
        $training = $this->training();
        $campaign = new Campaign(['subject' => 'Test']);
        $campaign->account_id = $training->account_id;
        $campaign->save();

        // One submitted credentials, one only clicked, one only opened.
        $submitter = $campaign->emails()->create(['target' => 'submit@acme.com']);
        $submitter->submit(); // sets submitted_at (+ hooked_at, opened_at)

        $clicker = $campaign->emails()->create(['target' => 'click@acme.com']);
        $clicker->hook();

        $opener = $campaign->emails()->create(['target' => 'open@acme.com']);
        $opener->open();

        $this->artisan('app:training:enroll-failed', [
            'campaign' => $campaign->uuid,
            'training' => $training->uuid,
        ])->assertSuccessful();

        $this->assertEquals(1, $training->enrollments()->count());
        $enrollment = $training->enrollments()->first();
        $this->assertEquals('submit@acme.com', $enrollment->target_email);
        $this->assertEquals($submitter->id, $enrollment->email_id);
    }

    public function test_enroll_failed_with_hooked_flag_includes_clickers(): void
    {
        $training = $this->training();
        $campaign = new Campaign(['subject' => 'Test']);
        $campaign->account_id = $training->account_id;
        $campaign->save();

        $submitter = $campaign->emails()->create(['target' => 'submit@acme.com']);
        $submitter->submit();
        $clicker = $campaign->emails()->create(['target' => 'click@acme.com']);
        $clicker->hook();

        $this->artisan('app:training:enroll-failed', [
            'campaign' => $campaign->uuid,
            'training' => $training->uuid,
            '--hooked' => true,
        ])->assertSuccessful();

        $this->assertEquals(2, $training->enrollments()->count());
    }

    public function test_enroll_failed_does_not_double_enroll(): void
    {
        $training = $this->training();
        $campaign = new Campaign(['subject' => 'Test']);
        $campaign->account_id = $training->account_id;
        $campaign->save();
        $submitter = $campaign->emails()->create(['target' => 'submit@acme.com']);
        $submitter->submit();

        $this->artisan('app:training:enroll-failed', ['campaign' => $campaign->uuid, 'training' => $training->uuid]);
        $this->artisan('app:training:enroll-failed', ['campaign' => $campaign->uuid, 'training' => $training->uuid]);

        $this->assertEquals(1, $training->enrollments()->count());
    }

    public function test_report_command_runs(): void
    {
        $training = $this->training();
        $training->enrollments()->create(['target_email' => 'x@acme.com']);

        $this->artisan('app:training:report', ['training' => $training->uuid])
            ->assertSuccessful()
            ->expectsOutputToContain('Remedial');
    }

    public function test_commands_reject_unknown_uuid(): void
    {
        $this->artisan('app:training:report', ['training' => 'nope'])->assertExitCode(2);
    }
}
