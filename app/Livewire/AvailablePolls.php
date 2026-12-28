<?php

namespace App\Livewire;

use App\Models\Poll;
use App\Models\Vote;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\On;
use Livewire\Component;

#[On('poll-created')] // Refreshes the list.
class AvailablePolls extends Component
{
    // Not kept between requests, so the message shows only right after a rejected vote.
    protected bool $optionUnavailable = false;

    public function vote(int $pollId, int $optionId): void
    {
        try {
            // The model checks that the option exists and belongs to the poll.
            Vote::create(['poll_id' => $pollId, 'option_id' => $optionId]);
        } catch (ValidationException) {
            $this->optionUnavailable = true;
        }
    }

    public function render()
    {
        // Sorted by id, because records can share the same created_at.
        $polls = Poll::query()
            ->with(['options' => fn ($query) => $query->withCount('votes')->orderBy('id')])
            ->latest('id')
            ->get();

        return view('livewire.available-polls', [
            'polls' => $polls,
            'optionUnavailable' => $this->optionUnavailable,
        ]);
    }
}
