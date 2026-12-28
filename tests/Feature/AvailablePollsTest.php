<?php

namespace Tests\Feature;

use App\Livewire\AvailablePolls;
use App\Livewire\CreatePoll;
use App\Models\Option;
use App\Models\Poll;
use App\Models\Vote;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;
use Tests\TestCase;

class AvailablePollsTest extends TestCase
{
    private const UNAVAILABLE = 'This option is no longer available';

    public function test_home_page_shows_the_list_after_the_create_poll_form(): void
    {
        $this->poll('Favourite language', ['PHP' => 0]);

        $this->get('/')
            ->assertOk()
            ->assertSeeLivewire(AvailablePolls::class)
            ->assertSeeInOrder(['Create Poll', 'Poll Title', 'Available Polls', 'Favourite language']);
    }

    public function test_polls_are_newest_first_with_ordered_options_and_counts(): void
    {
        $this->poll('Favourite language', ['PHP' => 2, 'Python' => 0]);
        $this->poll('Favourite editor', ['Vim' => 1]);

        Livewire::test(AvailablePolls::class)
            ->assertSeeInOrder([
                'Available Polls',
                'Favourite editor', 'Vote', 'Vim', '(1)',
                'Favourite language', 'Vote', 'PHP', '(2)', 'Vote', 'Python', '(0)',
            ])
            ->assertDontSee('No polls available yet')
            ->assertDontSee('No options available');
    }

    public function test_polls_and_options_with_the_same_text_keep_their_own_counts(): void
    {
        $first = $this->poll('Same title', ['PHP' => 1]);
        $this->addOption($first, 'PHP', 3);
        $this->poll('Same title', ['PHP' => 2]);

        Livewire::test(AvailablePolls::class)
            ->assertSeeInOrder(['Same title', 'PHP', '(2)', 'Same title', 'PHP', '(1)', 'PHP', '(3)']);
    }

    public function test_message_shows_when_there_are_no_polls(): void
    {
        Livewire::test(AvailablePolls::class)
            ->assertSee('No polls available yet')
            ->assertDontSeeHtml('<button');
    }

    public function test_poll_without_options_shows_a_message_and_no_vote_button(): void
    {
        $this->poll('Empty poll', []);

        Livewire::test(AvailablePolls::class)
            ->assertSeeInOrder(['Empty poll', 'No options available'])
            ->assertDontSeeHtml('<button');
    }

    public function test_html_in_titles_and_names_is_shown_as_text(): void
    {
        $this->poll('<i>Language</i>', ['<b>PHP</b>' => 0]);

        Livewire::test(AvailablePolls::class)
            ->assertSee(['<i>Language</i>', '<b>PHP</b>'])
            ->assertDontSeeHtml(['<i>Language</i>', '<b>PHP</b>']);
    }

    public function test_query_count_does_not_grow_with_the_number_of_polls(): void
    {
        Option::factory()->create();
        $queriesForOnePoll = $this->countListQueries();

        Option::factory()->count(19)->create();

        $this->assertDatabaseCount('polls', 20);
        $this->assertSame($queriesForOnePoll, $this->countListQueries());
    }

    public function test_vote_buttons_send_every_press(): void
    {
        $poll = $this->poll('Favourite language', ['PHP' => 0, 'Python' => 0]);
        [$php, $python] = $poll->options()->orderBy('id')->get()->all();

        // Without .async, Livewire merges identical presses that are waiting.
        Livewire::test(AvailablePolls::class)
            ->assertSeeHtmlInOrder([
                "wire:click.async=\"vote({$poll->id}, {$php->id})\"",
                "wire:click.async=\"vote({$poll->id}, {$python->id})\"",
            ]);
    }

    public function test_vote_is_stored_and_changes_only_that_count(): void
    {
        $other = $this->poll('Favourite editor', ['Vim' => 4]);
        $poll = $this->poll('Favourite language', ['PHP' => 2, 'Python' => 1]);
        $php = $poll->options()->firstWhere('name', 'PHP');

        Livewire::test(AvailablePolls::class)
            ->call('vote', $poll->id, $php->id)
            ->assertSeeInOrder(['PHP', '(3)', 'Python', '(1)', 'Vim', '(4)'])
            ->assertDontSee(self::UNAVAILABLE);

        $this->assertDatabaseCount('votes', 8);
        $this->assertSame(3, $php->votes()->where('poll_id', $poll->id)->count());
        $this->assertSame(4, Vote::where('poll_id', $other->id)->count());
    }

    public function test_repeat_votes_are_all_stored_and_still_shown_later(): void
    {
        $poll = $this->poll('Favourite language', ['PHP' => 0, 'Python' => 0]);
        [$php, $python] = $poll->options()->orderBy('id')->get()->all();

        Livewire::test(AvailablePolls::class)
            ->call('vote', $poll->id, $php->id)
            ->call('vote', $poll->id, $php->id)
            ->call('vote', $poll->id, $python->id)
            ->assertSeeInOrder(['PHP', '(2)', 'Python', '(1)']);

        $this->assertDatabaseCount('votes', 3);

        Livewire::test(AvailablePolls::class)
            ->assertSeeInOrder(['PHP', '(2)', 'Python', '(1)']);
    }

    public function test_invalid_votes_store_nothing_and_show_a_message_until_the_next_vote(): void
    {
        $poll = $this->poll('Favourite language', ['PHP' => 0]);
        $otherPoll = $this->poll('Favourite editor', ['Vim' => 0]);
        $php = $poll->options()->sole();

        $list = Livewire::test(AvailablePolls::class)->assertDontSee(self::UNAVAILABLE);

        $invalidVotes = [
            'unknown option' => [$poll->id, 999],
            'unknown poll' => [999, $php->id],
            'option of another poll' => [$otherPoll->id, $php->id],
        ];

        foreach ($invalidVotes as $case => [$pollId, $optionId]) {
            $list->call('vote', $pollId, $optionId)->assertSee(self::UNAVAILABLE);
            $this->assertSame(0, Vote::count(), "A vote was stored for: $case.");
        }

        $list->call('vote', $poll->id, $php->id)
            ->assertDontSee(self::UNAVAILABLE)
            ->assertSee('(1)');
    }

    public function test_voting_on_a_deleted_option_shows_a_message_and_refreshes_the_list(): void
    {
        $poll = $this->poll('Favourite language', ['PHP' => 0, 'Python' => 0]);
        $php = $poll->options()->firstWhere('name', 'PHP');

        $list = Livewire::test(AvailablePolls::class)->assertSee('PHP');
        $php->delete();

        $list->call('vote', $poll->id, $php->id)
            ->assertSee(self::UNAVAILABLE)
            ->assertDontSee('PHP')
            ->assertSee('Python');

        $this->assertDatabaseCount('votes', 0);
    }

    public function test_saving_a_poll_announces_it_and_keeps_the_confirmation(): void
    {
        Livewire::test(CreatePoll::class)
            ->set('title', 'Favourite language')
            ->set('options', ['PHP', 'Python'])
            ->assertNotDispatched('poll-created')
            ->call('createPoll')
            ->assertDispatched('poll-created')
            ->assertSee('Poll created');
    }

    public function test_invalid_poll_is_not_announced(): void
    {
        Livewire::test(CreatePoll::class)
            ->call('createPoll')
            ->assertHasErrors(['title', 'options.0'])
            ->assertNotDispatched('poll-created');
    }

    public function test_list_shows_new_polls_first_after_they_are_announced(): void
    {
        $list = Livewire::test(AvailablePolls::class)->assertSee('No polls available yet');

        $this->poll('Favourite language', ['PHP' => 0]);

        $list->dispatch('poll-created')
            ->assertSeeInOrder(['Favourite language', 'PHP', '(0)'])
            ->assertDontSee('No polls available yet');

        $this->poll('Favourite editor', ['Vim' => 0, 'Emacs' => 0]);

        $list->dispatch('poll-created')
            ->assertSeeInOrder(['Favourite editor', 'Vim', '(0)', 'Emacs', '(0)', 'Favourite language']);
    }

    /**
     * @param  array<string, int>  $options  Vote counts keyed by option name.
     */
    private function poll(string $title, array $options): Poll
    {
        $poll = Poll::create(['title' => $title]);

        foreach ($options as $name => $votes) {
            $this->addOption($poll, $name, $votes);
        }

        return $poll;
    }

    private function addOption(Poll $poll, string $name, int $votes = 0): Option
    {
        $option = $poll->options()->create(['name' => $name]);

        Vote::factory()->count($votes)->create([
            'poll_id' => $poll->id,
            'option_id' => $option->id,
        ]);

        return $option;
    }

    private function countListQueries(): int
    {
        DB::flushQueryLog();
        DB::enableQueryLog();

        Livewire::test(AvailablePolls::class);

        DB::disableQueryLog();

        return count(DB::getQueryLog());
    }
}
