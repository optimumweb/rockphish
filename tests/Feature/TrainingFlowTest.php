<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\Question;
use App\Models\Training;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TrainingFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function makeTraining(bool $published = true, string $locale = 'en'): Training
    {
        $account = Account::create(['name' => 'Test']);

        $training = Training::create([
            'account_id' => $account->id,
            'title' => 'Phishing 101',
            'description' => 'Learn the basics.',
            'pass_mark' => 70,
            'is_published' => $published,
            'locale' => $locale,
        ]);

        $training->lessons()->create(['title' => 'Lesson A', 'body' => '<p>A</p>', 'position' => 1]);
        $training->lessons()->create(['title' => 'Lesson B', 'body' => '<p>B</p>', 'position' => 2]);

        $training->questions()->create([
            'prompt' => 'Q1', 'position' => 1,
            'choices' => [['text' => 'wrong', 'is_correct' => false], ['text' => 'right', 'is_correct' => true]],
        ]);
        $training->questions()->create([
            'prompt' => 'Q2', 'position' => 2,
            'choices' => [['text' => 'right', 'is_correct' => true], ['text' => 'wrong', 'is_correct' => false]],
        ]);

        return $training;
    }

    protected function enroll(Training $training): Enrollment
    {
        return Enrollment::create([
            'training_id' => $training->id,
            'target_email' => 'target@acme.com',
            'target_name' => 'Target',
        ]);
    }

    public function test_overview_loads_and_starts_enrollment(): void
    {
        $enrollment = $this->enroll($this->makeTraining());

        $this->assertNull($enrollment->started_at);

        $this->get(route('training.show', $enrollment))
            ->assertOk()
            ->assertSee('Phishing 101');

        $this->assertNotNull($enrollment->fresh()->started_at);
    }

    public function test_unpublished_training_is_not_accessible(): void
    {
        $enrollment = $this->enroll($this->makeTraining(published: false));

        $this->get(route('training.show', $enrollment))->assertNotFound();
    }

    public function test_completing_a_lesson_records_progress(): void
    {
        $training = $this->makeTraining();
        $enrollment = $this->enroll($training);
        $lesson = $training->lessons->first();

        $this->post(route('training.lesson.complete', [$enrollment, $lesson]))
            ->assertRedirect();

        $this->assertTrue($enrollment->fresh()->hasCompletedLesson($lesson));
        $this->assertEquals(50, $enrollment->fresh()->progressPercent());
    }

    public function test_lesson_from_another_training_is_rejected(): void
    {
        $enrollment = $this->enroll($this->makeTraining());
        $otherLesson = Lesson::where('training_id', '!=', $enrollment->training_id)
            ->first() ?? $this->makeTraining()->lessons->first();

        $this->get(route('training.lesson', [$enrollment, $otherLesson]))->assertNotFound();
    }

    public function test_passing_quiz_records_score_and_completion(): void
    {
        $training = $this->makeTraining();
        $enrollment = $this->enroll($training);
        $questions = $training->questions;

        $answers = [
            $questions[0]->id => 1, // correct
            $questions[1]->id => 0, // correct
        ];

        $this->post(route('training.quiz.submit', $enrollment), ['answers' => $answers])
            ->assertRedirect(route('training.result', $enrollment));

        $fresh = $enrollment->fresh();
        $this->assertEquals(100, $fresh->score);
        $this->assertTrue($fresh->passed);
        $this->assertNotNull($fresh->completed_at);
        $this->assertEquals('passed', $fresh->status());
    }

    public function test_failing_quiz_does_not_complete(): void
    {
        $training = $this->makeTraining();
        $enrollment = $this->enroll($training);
        $questions = $training->questions;

        $answers = [
            $questions[0]->id => 0, // wrong
            $questions[1]->id => 1, // wrong
        ];

        $this->post(route('training.quiz.submit', $enrollment), ['answers' => $answers])
            ->assertRedirect(route('training.result', $enrollment));

        $fresh = $enrollment->fresh();
        $this->assertEquals(0, $fresh->score);
        $this->assertFalse($fresh->passed);
        $this->assertNull($fresh->completed_at);
        $this->assertEquals('in_progress', $fresh->status());
    }

    public function test_best_score_is_kept_across_attempts(): void
    {
        $training = $this->makeTraining();
        $enrollment = $this->enroll($training);
        $questions = $training->questions;

        // First attempt: 50%
        $this->post(route('training.quiz.submit', $enrollment), ['answers' => [
            $questions[0]->id => 1, $questions[1]->id => 1,
        ]]);

        // Second attempt: 0% — best score should remain 50%, not downgrade.
        $this->post(route('training.quiz.submit', $enrollment), ['answers' => [
            $questions[0]->id => 0, $questions[1]->id => 1,
        ]]);

        $fresh = $enrollment->fresh();
        $this->assertEquals(50, $fresh->score);
        $this->assertEquals(2, $fresh->attempts);
    }

    public function test_english_training_is_delivered_in_english(): void
    {
        $enrollment = $this->enroll($this->makeTraining());

        $this->get(route('training.show', $enrollment))
            ->assertOk()
            ->assertSee('<html lang="en">', false)
            ->assertSee('Your progress')
            ->assertSee('Start the quiz');
    }

    public function test_french_training_is_delivered_in_french(): void
    {
        $training = $this->makeTraining(locale: 'fr');
        $enrollment = $this->enroll($training);

        $this->get(route('training.show', $enrollment))
            ->assertOk()
            ->assertSee('<html lang="fr">', false)
            ->assertSee('Votre progression')
            ->assertSee('Commencer le quiz')
            ->assertDontSee('Your progress');

        $this->get(route('training.lesson', [$enrollment, $training->lessons->first()]))
            ->assertOk()
            ->assertSee('Marquer comme terminée et continuer');

        $this->get(route('training.quiz', $enrollment))
            ->assertOk()
            ->assertSee('Soumettre mes réponses');

        $questions = $training->questions;
        $this->post(route('training.quiz.submit', $enrollment), ['answers' => [
            $questions[0]->id => 1, $questions[1]->id => 0,
        ]]);

        $this->get(route('training.result', $enrollment))
            ->assertOk()
            ->assertSee('Vous avez réussi !');
    }

    public function test_finishing_lessons_flashes_message_in_training_language(): void
    {
        $training = $this->makeTraining(locale: 'fr');
        $enrollment = $this->enroll($training);

        $this->post(route('training.lesson.complete', [$enrollment, $training->lessons->last()]))
            ->assertSessionHas('status', 'Toutes les leçons sont terminées — vous pouvez maintenant faire le quiz.');
    }
}
