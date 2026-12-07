<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\Training;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTrainingTest extends TestCase
{
    use RefreshDatabase;

    protected function admin(): User
    {
        return User::factory()->create();
    }

    public function test_admin_area_requires_authentication(): void
    {
        $this->get(route('admin.trainings.index'))->assertRedirect(route('login'));
    }

    public function test_admin_can_create_a_training(): void
    {
        $user = $this->admin();

        $response = $this->actingAs($user)->post(route('admin.trainings.store'), [
            'title' => 'New Training',
            'description' => 'Desc',
            'locale' => 'fr',
            'pass_mark' => 80,
        ]);

        $training = Training::where('title', 'New Training')->first();

        $this->assertNotNull($training);
        $this->assertEquals($user->account_id, $training->account_id);
        $this->assertEquals('fr', $training->locale);
        $response->assertRedirect(route('admin.trainings.show', $training));
    }

    public function test_training_language_must_be_supported(): void
    {
        $user = $this->admin();

        $this->actingAs($user)->post(route('admin.trainings.store'), [
            'title' => 'Bad Language',
            'locale' => 'de',
            'pass_mark' => 80,
        ])->assertSessionHasErrors('locale');

        $this->assertDatabaseMissing('trainings', ['title' => 'Bad Language']);
    }

    public function test_training_defaults_to_english(): void
    {
        $training = Training::create(['account_id' => $this->admin()->account_id, 'title' => 'T', 'pass_mark' => 70]);

        $this->assertEquals('en', $training->locale);
        $this->assertEquals('English', $training->language);
    }

    public function test_admin_can_add_a_lesson_and_question(): void
    {
        $user = $this->admin();
        $training = Training::create([
            'account_id' => $user->account_id, 'title' => 'T', 'pass_mark' => 70,
        ]);

        $this->actingAs($user)->post(route('admin.trainings.lessons.store', $training), [
            'title' => 'Lesson 1', 'body' => '<p>hi</p>', 'video_url' => 'https://youtu.be/abc',
        ])->assertRedirect(route('admin.trainings.show', $training));

        $this->assertDatabaseHas('lessons', ['training_id' => $training->id, 'title' => 'Lesson 1']);

        $this->actingAs($user)->post(route('admin.trainings.questions.store', $training), [
            'prompt' => 'Q?',
            'choice_text' => ['wrong', 'right', ''],
            'correct' => 1,
        ])->assertRedirect(route('admin.trainings.show', $training));

        $question = $training->questions()->first();
        $this->assertNotNull($question);
        $this->assertCount(2, $question->choices); // empty choice dropped
        $this->assertTrue($question->choices[1]['is_correct']);
        $this->assertEquals('right', $question->choices[1]['text']);
    }

    public function test_question_requires_a_correct_choice_among_non_empty(): void
    {
        $user = $this->admin();
        $training = Training::create(['account_id' => $user->account_id, 'title' => 'T', 'pass_mark' => 70]);

        // 'correct' points at an empty row -> validation error.
        $this->actingAs($user)->post(route('admin.trainings.questions.store', $training), [
            'prompt' => 'Q?',
            'choice_text' => ['a', 'b', ''],
            'correct' => 2,
        ])->assertSessionHasErrors('correct');

        $this->assertEquals(0, $training->questions()->count());
    }

    public function test_enrolling_creates_unique_enrollments_and_dedupes(): void
    {
        $user = $this->admin();
        $training = Training::create(['account_id' => $user->account_id, 'title' => 'T', 'pass_mark' => 70]);

        $this->actingAs($user)->post(route('admin.trainings.enrollments.store', $training), [
            'emails' => "alice@acme.com, bob@acme.com\nalice@acme.com, not-an-email",
        ])->assertRedirect();

        // alice + bob, deduped; invalid skipped.
        $this->assertEquals(2, $training->enrollments()->count());

        // Re-enrolling alice does not create a duplicate.
        $this->actingAs($user)->post(route('admin.trainings.enrollments.store', $training), [
            'emails' => 'alice@acme.com',
        ]);
        $this->assertEquals(2, $training->enrollments()->count());
    }

    public function test_publish_toggle(): void
    {
        $user = $this->admin();
        $training = Training::create(['account_id' => $user->account_id, 'title' => 'T', 'pass_mark' => 70, 'is_published' => false]);

        $this->actingAs($user)->patch(route('admin.trainings.publish', $training));
        $this->assertTrue($training->fresh()->is_published);

        $this->actingAs($user)->patch(route('admin.trainings.publish', $training));
        $this->assertFalse($training->fresh()->is_published);
    }

    public function test_cannot_access_another_accounts_training(): void
    {
        $user = $this->admin();
        $otherAccount = Account::factory()->create();
        $foreign = Training::create(['account_id' => $otherAccount->id, 'title' => 'Foreign', 'pass_mark' => 70]);

        $this->actingAs($user)->get(route('admin.trainings.show', $foreign))->assertForbidden();
        $this->actingAs($user)->get(route('admin.trainings.enrollments.index', $foreign))->assertForbidden();
    }

    public function test_results_page_loads(): void
    {
        $user = $this->admin();
        $training = Training::create(['account_id' => $user->account_id, 'title' => 'T', 'pass_mark' => 70]);
        $training->enrollments()->create(['target_email' => 'x@acme.com']);

        $this->actingAs($user)->get(route('admin.trainings.enrollments.index', $training))
            ->assertOk()
            ->assertSee('x@acme.com');
    }

    /**
     * Render-test every admin GET view to catch Blade/component errors.
     */
    public function test_all_admin_pages_render(): void
    {
        $user = $this->admin();
        $training = Training::create([
            'account_id' => $user->account_id, 'title' => 'Renderable', 'pass_mark' => 70, 'is_published' => true,
        ]);
        $lesson = $training->lessons()->create(['title' => 'L1', 'body' => '<p>x</p>', 'position' => 1]);
        $question = $training->questions()->create([
            'prompt' => 'Q1', 'position' => 1,
            'choices' => [['text' => 'a', 'is_correct' => true], ['text' => 'b', 'is_correct' => false]],
        ]);

        $this->actingAs($user);

        $this->get(route('dashboard'))->assertOk()->assertSee('Dashboard');
        $this->get(route('admin.trainings.index'))->assertOk()->assertSee('Renderable');
        $this->get(route('admin.trainings.create'))->assertOk();
        $this->get(route('admin.trainings.show', $training))->assertOk()->assertSee('Renderable');
        $this->get(route('admin.trainings.edit', $training))->assertOk();
        $this->get(route('admin.trainings.lessons.create', $training))->assertOk();
        $this->get(route('admin.trainings.lessons.edit', [$training, $lesson]))->assertOk();
        $this->get(route('admin.trainings.questions.create', $training))->assertOk();
        $this->get(route('admin.trainings.questions.edit', [$training, $question]))->assertOk()->assertSee('Q1');
        $this->get(route('admin.trainings.enrollments.index', $training))->assertOk();
    }
}
