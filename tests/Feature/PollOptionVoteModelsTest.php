<?php

namespace Tests\Feature;

use App\Models\Option;
use App\Models\Poll;
use App\Models\Vote;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class PollOptionVoteModelsTest extends TestCase
{
    public function test_poll_can_be_stored_and_retrieved_with_title(): void
    {
        $poll = Poll::query()->create([
            'title' => 'Favorite framework',
        ]);

        $this->assertSame('Favorite framework', $poll->fresh()->title);
        $this->assertDatabaseHas('polls', [
            'id' => $poll->id,
            'title' => 'Favorite framework',
        ]);
    }

    public function test_poll_without_title_is_rejected(): void
    {
        $this->expectException(ValidationException::class);

        try {
            Poll::query()->create([]);
        } finally {
            $this->assertDatabaseCount('polls', 0);
        }
    }

    public function test_poll_with_empty_title_is_rejected(): void
    {
        $this->expectException(ValidationException::class);

        try {
            Poll::query()->create([
                'title' => '',
            ]);
        } finally {
            $this->assertDatabaseCount('polls', 0);
        }
    }

    public function test_poll_with_whitespace_title_is_rejected(): void
    {
        $this->expectException(ValidationException::class);

        try {
            Poll::query()->create([
                'title' => '   ',
            ]);
        } finally {
            $this->assertDatabaseCount('polls', 0);
        }
    }

    public function test_new_poll_returns_an_empty_options_list(): void
    {
        $poll = Poll::query()->create([
            'title' => 'Empty poll',
        ]);

        $this->assertCount(0, $poll->options);
    }

    public function test_option_can_be_created_for_a_poll(): void
    {
        $poll = Poll::factory()->create();

        $option = Option::query()->create([
            'poll_id' => $poll->id,
            'name' => 'Laravel',
        ]);

        $this->assertTrue($option->poll->is($poll));
        $this->assertTrue($poll->options->contains($option));
        $this->assertSame('Laravel', $option->fresh()->name);
    }

    public function test_poll_can_own_two_options(): void
    {
        $poll = Poll::factory()->create();

        Option::query()->create([
            'poll_id' => $poll->id,
            'name' => 'Laravel',
        ]);
        Option::query()->create([
            'poll_id' => $poll->id,
            'name' => 'Livewire',
        ]);

        $this->assertEqualsCanonicalizing(
            ['Laravel', 'Livewire'],
            $poll->fresh()->options->pluck('name')->all()
        );
    }

    public function test_duplicate_option_names_are_allowed_on_the_same_poll(): void
    {
        $poll = Poll::factory()->create();

        Option::query()->create([
            'poll_id' => $poll->id,
            'name' => 'Same',
        ]);
        Option::query()->create([
            'poll_id' => $poll->id,
            'name' => 'Same',
        ]);

        $this->assertCount(2, $poll->fresh()->options);
    }

    public function test_option_without_name_is_rejected(): void
    {
        $poll = Poll::factory()->create();

        $this->expectException(ValidationException::class);

        try {
            Option::query()->create([
                'poll_id' => $poll->id,
            ]);
        } finally {
            $this->assertDatabaseCount('options', 0);
        }
    }

    public function test_option_with_empty_or_whitespace_name_is_rejected(): void
    {
        $poll = Poll::factory()->create();

        foreach (['', '   '] as $name) {
            try {
                Option::query()->create([
                    'poll_id' => $poll->id,
                    'name' => $name,
                ]);
                $this->fail('Expected option creation to be rejected.');
            } catch (ValidationException) {
                $this->assertDatabaseCount('options', 0);
            }
        }
    }

    public function test_option_without_parent_poll_is_rejected(): void
    {
        $this->expectException(ValidationException::class);

        try {
            Option::query()->create([
                'name' => 'Orphan',
            ]);
        } finally {
            $this->assertDatabaseCount('options', 0);
        }
    }

    public function test_option_with_unknown_parent_poll_is_rejected(): void
    {
        try {
            Option::query()->create([
                'poll_id' => 999,
                'name' => 'Missing poll',
            ]);
            $this->fail('Expected option creation to be rejected.');
        } catch (ValidationException|QueryException) {
            $this->assertDatabaseCount('options', 0);
        }
    }

    public function test_vote_can_be_recorded_for_an_option(): void
    {
        $option = Option::factory()->create();

        $vote = Vote::query()->create([
            'poll_id' => $option->poll_id,
            'option_id' => $option->id,
        ]);

        $this->assertTrue($vote->option->is($option));
        $this->assertTrue($option->votes->contains($vote));
    }

    public function test_option_can_collect_two_votes(): void
    {
        $option = Option::factory()->create();

        Vote::query()->create([
            'poll_id' => $option->poll_id,
            'option_id' => $option->id,
        ]);
        Vote::query()->create([
            'poll_id' => $option->poll_id,
            'option_id' => $option->id,
        ]);

        $this->assertCount(2, $option->fresh()->votes);
    }

    public function test_vote_resolves_to_the_poll_that_owns_its_option(): void
    {
        $option = Option::factory()->create();

        $vote = Vote::query()->create([
            'poll_id' => $option->poll_id,
            'option_id' => $option->id,
        ]);

        $this->assertSame($option->poll_id, $vote->poll_id);
        $this->assertTrue($vote->option->poll->is($option->poll));
        $this->assertTrue($vote->poll->is($option->poll));
    }

    public function test_vote_without_parent_option_is_rejected(): void
    {
        $poll = Poll::factory()->create();

        $this->expectException(ValidationException::class);

        try {
            Vote::query()->create([
                'poll_id' => $poll->id,
            ]);
        } finally {
            $this->assertDatabaseCount('votes', 0);
        }
    }

    public function test_vote_with_unknown_parent_option_is_rejected(): void
    {
        $poll = Poll::factory()->create();

        try {
            Vote::query()->create([
                'poll_id' => $poll->id,
                'option_id' => 999,
            ]);
            $this->fail('Expected vote creation to be rejected.');
        } catch (ValidationException|QueryException) {
            $this->assertDatabaseCount('votes', 0);
        }
    }

    public function test_vote_is_rejected_when_option_belongs_to_a_different_poll(): void
    {
        $option = Option::factory()->create();
        $otherPoll = Poll::factory()->create();

        $this->expectException(ValidationException::class);

        try {
            Vote::query()->create([
                'poll_id' => $otherPoll->id,
                'option_id' => $option->id,
            ]);
        } finally {
            $this->assertDatabaseCount('votes', 0);
        }
    }

    public function test_poll_option_and_vote_tables_exist(): void
    {
        $this->assertTrue(Schema::hasTable('polls'));
        $this->assertTrue(Schema::hasTable('options'));
        $this->assertTrue(Schema::hasTable('votes'));
        $this->assertTrue(Schema::hasColumns('votes', ['poll_id', 'option_id']));
    }

    public function test_deleting_a_poll_removes_dependent_options_and_votes(): void
    {
        $poll = Poll::factory()->create();
        $option = Option::factory()->for($poll)->create();
        Vote::factory()->create([
            'poll_id' => $poll->id,
            'option_id' => $option->id,
        ]);

        $poll->delete();

        $this->assertDatabaseCount('polls', 0);
        $this->assertDatabaseCount('options', 0);
        $this->assertDatabaseCount('votes', 0);
    }

    public function test_deleting_an_option_removes_dependent_votes(): void
    {
        $option = Option::factory()->create();
        Vote::factory()->create([
            'poll_id' => $option->poll_id,
            'option_id' => $option->id,
        ]);

        $option->delete();

        $this->assertDatabaseCount('options', 0);
        $this->assertDatabaseCount('votes', 0);
        $this->assertDatabaseCount('polls', 1);
    }

    public function test_database_seeder_creates_the_verification_graph(): void
    {
        $this->seed(DatabaseSeeder::class);

        $polls = Poll::query()->with('options.votes')->orderBy('id')->get();

        $this->assertCount(2, $polls);
        $this->assertSame(2, $polls[0]->options->count());
        $this->assertSame(4, $polls[1]->options->count());
        $this->assertDatabaseCount('options', 6);
        $this->assertDatabaseCount('votes', 6);

        foreach ($polls as $poll) {
            $this->assertGreaterThanOrEqual(2, $poll->options->count());
            $this->assertLessThanOrEqual(4, $poll->options->count());

            foreach ($poll->options as $option) {
                $this->assertSame($poll->id, $option->poll_id);
                $this->assertCount(1, $option->votes);
                $this->assertSame($poll->id, $option->votes->first()->poll_id);
                $this->assertSame($option->id, $option->votes->first()->option_id);
            }
        }
    }
}
