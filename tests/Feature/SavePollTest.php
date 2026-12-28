<?php

namespace Tests\Feature;

use App\Livewire\CreatePoll;
use App\Models\Option;
use App\Models\Poll;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;
use RuntimeException;
use Tests\TestCase;

class SavePollTest extends TestCase
{
    use RefreshDatabase;

    public function test_valid_poll_is_stored_with_its_trimmed_options_in_order(): void
    {
        $this->form('  Favourite language ', ['PHP', ' Python ', 'Ruby'])
            ->call('createPoll')
            ->assertHasNoErrors();

        $this->assertStoredPoll('Favourite language', ['PHP', 'Python', 'Ruby']);
    }

    public function test_removed_options_are_not_stored(): void
    {
        $this->form('Favourite language', ['PHP', 'Python', 'Ruby'])
            ->call('removeOption', 1)
            ->call('createPoll')
            ->assertHasNoErrors();

        $this->assertStoredPoll('Favourite language', ['PHP', 'Ruby']);
    }

    public function test_duplicate_options_are_stored_separately(): void
    {
        $this->form('Favourite language', ['PHP', 'PHP'])
            ->call('createPoll')
            ->assertHasNoErrors();

        $this->assertStoredPoll('Favourite language', ['PHP', 'PHP']);
    }

    public function test_form_resets_and_confirms_until_the_next_change(): void
    {
        $this->form('Favourite language', ['PHP', 'Python'])
            ->assertDontSee('Poll created')
            ->call('createPoll')
            ->assertHasNoErrors()
            ->assertSet('title', '')
            ->assertSet('options', [''])
            ->assertSee('Poll created')
            ->set('title', 'Next poll')
            ->assertDontSee('Poll created');
    }

    public function test_nothing_is_stored_when_saving_fails_part_way(): void
    {
        Option::creating(function (Option $option): void {
            if ($option->name === 'Python') {
                throw new RuntimeException('Storage failed');
            }
        });

        $form = $this->form('Favourite language', ['PHP', 'Python']);

        try {
            $form->call('createPoll');
            $this->fail('The storage failure was not raised.');
        } catch (RuntimeException $e) {
            $this->assertSame('Storage failed', $e->getMessage());
        }

        $this->assertNothingStored();
        $form->assertSet('title', 'Favourite language')
            ->assertSet('options', ['PHP', 'Python']);
    }

    public function test_view_has_no_form_element_that_enter_could_submit(): void
    {
        Livewire::test(CreatePoll::class)
            ->assertDontSeeHtml('<form')
            ->assertSeeHtml('wire:click="createPoll"');
    }

    public function test_untouched_form_shows_required_messages_and_stores_nothing(): void
    {
        Livewire::test(CreatePoll::class)
            ->call('createPoll')
            ->assertSeeInOrder([
                'The Poll Title field is required.',
                'The Option 1 field is required.',
            ]);

        $this->assertNothingStored();
    }

    #[DataProvider('invalidPolls')]
    public function test_invalid_poll_shows_its_message_and_stores_nothing(
        string $title,
        array $options,
        string $field,
        string $message,
    ): void {
        $form = $this->form($title, $options)
            ->call('createPoll')
            ->assertSee($message)
            ->assertSet('title', $title)
            ->assertSet('options', $options);

        $this->assertSame([$field => [$message]], $form->errors()->toArray());
        $this->assertNothingStored();
    }

    public static function invalidPolls(): array
    {
        $title = 'Favourite language';

        return [
            'title empty' => ['', ['PHP'], 'title', 'The Poll Title field is required.'],
            'title only spaces' => ['    ', ['PHP'], 'title', 'The Poll Title field is required.'],
            'title 2 characters' => ['ab', ['PHP'], 'title', 'The Poll Title field must be at least 3 characters.'],
            'title 2 characters plus spaces' => ['  ab  ', ['PHP'], 'title', 'The Poll Title field must be at least 3 characters.'],
            'title 256 characters' => [str_repeat('a', 256), ['PHP'], 'title', 'The Poll Title field must not be greater than 255 characters.'],
            'option empty' => [$title, ['PHP', ''], 'options.1', 'The Option 2 field is required.'],
            'option 2 characters' => [$title, ['PHP', 'Go'], 'options.1', 'The Option 2 field must be at least 3 characters.'],
            'option 256 characters' => [$title, [str_repeat('a', 256)], 'options.0', 'The Option 1 field must not be greater than 255 characters.'],
            'option after a gap in the keys' => [$title, [0 => 'PHP', 2 => 'Go'], 'options.2', 'The Option 2 field must be at least 3 characters.'],
            'no options' => [$title, [], 'options', 'At least one option is required.'],
            '11 options' => [$title, array_fill(0, 11, 'PHP'), 'options', 'At most 10 options are allowed.'],
        ];
    }

    #[DataProvider('pollsAtTheLimits')]
    public function test_polls_at_the_exact_limits_are_stored(string $title, array $options): void
    {
        $this->form($title, $options)
            ->call('createPoll')
            ->assertHasNoErrors();

        $this->assertStoredPoll($title, $options);
    }

    public static function pollsAtTheLimits(): array
    {
        return [
            '3 characters and 1 option' => ['abc', ['PHP']],
            '255 characters and 10 options' => [str_repeat('a', 255), array_fill(0, 10, str_repeat('b', 255))],
        ];
    }

    public function test_add_option_stops_at_ten_until_a_row_is_removed(): void
    {
        $message = 'At most 10 options are allowed.';

        $this->form('Favourite language', array_fill(0, 10, 'PHP'))
            ->assertDontSee($message)
            ->call('addOption')
            ->assertCount('options', 10)
            ->assertSee($message)
            ->call('removeOption', 4)
            ->assertCount('options', 9)
            ->assertDontSee($message)
            ->call('addOption')
            ->assertCount('options', 10)
            ->assertDontSee($message);
    }

    public function test_title_is_checked_while_typing(): void
    {
        $message = 'The Poll Title field must be at least 3 characters.';

        $form = Livewire::test(CreatePoll::class)
            ->assertSeeHtml(['wire:model.live="title"', 'wire:model.live="options.0"'])
            ->set('title', 'ab')
            ->assertSee($message);

        $this->assertSame(['title'], $form->errors()->keys(), 'Untouched options must show no errors.');

        $form->set('title', 'abc')
            ->assertDontSee($message)
            ->assertHasNoErrors();
    }

    public function test_option_is_checked_while_typing_on_its_own_row_only(): void
    {
        $form = Livewire::test(CreatePoll::class)
            ->call('addOption')
            ->call('addOption')
            ->set('options.1', 'Go')
            ->assertSee('The Option 2 field must be at least 3 characters.');

        $this->assertSame(['options.1'], $form->errors()->keys());

        $form->set('options.1', 'Golang')->assertHasNoErrors();
    }

    public function test_row_errors_follow_their_rows_when_another_is_removed(): void
    {
        $form = $this->form('Favourite language', ['PHP', 'Ruby', '', '', ''])
            ->set('options.2', 'Go')
            ->set('options.3', 'C')
            ->call('removeOption', 0);

        // The untouched last row stays without an error.
        $this->assertSame([
            'options.2' => ['The Option 2 field must be at least 3 characters.'],
            'options.3' => ['The Option 3 field must be at least 3 characters.'],
        ], collect($form->errors()->toArray())->sortKeys()->all());

        $form->call('removeOption', 2);

        $this->assertSame([
            'options.3' => ['The Option 2 field must be at least 3 characters.'],
        ], $form->errors()->toArray());
    }

    private function form(string $title, array $options): Testable
    {
        return Livewire::test(CreatePoll::class)
            ->set('title', $title)
            ->set('options', $options);
    }

    private function assertStoredPoll(string $title, array $options): void
    {
        $this->assertDatabaseCount('polls', 1);
        $this->assertDatabaseCount('options', count($options));

        $poll = Poll::sole();

        $this->assertSame($title, $poll->title);
        $this->assertSame($options, $poll->options()->orderBy('id')->pluck('name')->all());
    }

    private function assertNothingStored(): void
    {
        $this->assertDatabaseCount('polls', 0);
        $this->assertDatabaseCount('options', 0);
    }
}
