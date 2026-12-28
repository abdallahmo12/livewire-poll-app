<?php

namespace Tests\Feature;

use App\Livewire\CreatePoll;
use Livewire\Livewire;
use Tests\TestCase;

class CreatePollFormTest extends TestCase
{
    public function test_home_page_includes_the_create_poll_component(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSeeLivewire(CreatePoll::class);
    }

    public function test_form_starts_with_an_empty_title_and_one_empty_option(): void
    {
        Livewire::test(CreatePoll::class)
            ->assertSet('title', '')
            ->assertSet('options', [''])
            ->assertSeeInOrder(['Create Poll', 'Poll Title', 'Add Option', 'Option 1', 'Remove']);
    }

    public function test_title_is_kept(): void
    {
        Livewire::test(CreatePoll::class)
            ->set('title', 'Favourite language')
            ->assertSet('title', 'Favourite language');
    }

    public function test_add_option_appends_an_empty_option_and_keeps_entered_values(): void
    {
        Livewire::test(CreatePoll::class)
            ->set('title', 'Favourite language')
            ->set('options.0', 'First')
            ->call('addOption')
            ->assertSet('title', 'Favourite language')
            ->assertSet('options', ['First', ''])
            ->assertSeeInOrder(['Option 1', 'Option 2']);
    }

    public function test_remove_option_removes_only_that_row_and_renumbers_labels(): void
    {
        Livewire::test(CreatePoll::class)
            ->set('options', ['First', 'Second', 'Third'])
            ->call('removeOption', 1)
            ->assertSet('options', [0 => 'First', 2 => 'Third'])
            ->assertSeeInOrder(['Option 1', 'Option 2'])
            ->assertDontSee('Option 3');
    }

    public function test_every_option_can_be_removed_and_added_again(): void
    {
        Livewire::test(CreatePoll::class)
            ->call('removeOption', 0)
            ->assertSet('options', [])
            ->assertSee(['Poll Title', 'Add Option'])
            ->assertDontSee(['Option 1', 'Remove'])
            ->call('addOption')
            ->assertCount('options', 1)
            ->assertSee('Option 1');
    }

    public function test_removing_an_unknown_option_changes_nothing(): void
    {
        Livewire::test(CreatePoll::class)
            ->set('options', ['First'])
            ->call('removeOption', 5)
            ->assertSet('options', ['First']);
    }
}
