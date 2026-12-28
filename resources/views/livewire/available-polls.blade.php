<div class="mt-10">
  <h2 class="mb-6 text-2xl">Available Polls</h2>

  @if ($optionUnavailable)
    <p class="error sticky top-0 mb-4 bg-white py-2" role="alert">This option is no longer available</p>
  @endif

  @forelse ($polls as $poll)
    <div class="mb-6" wire:key="poll-{{ $poll->id }}">
      <h3 class="mb-2 break-words text-xl">{{ $poll->title }}</h3>

      @forelse ($poll->options as $option)
        <div class="mb-2 flex items-start gap-2" wire:key="option-{{ $option->id }}">
          {{-- .async, because Livewire merges identical waiting presses and would lose votes. --}}
          <button type="button" class="btn shrink-0"
            wire:click.async="vote({{ $poll->id }}, {{ $option->id }})">Vote</button>
          <span class="min-w-0 break-words py-1">{{ $option->name }}</span>
          <span class="shrink-0 py-1">({{ $option->votes_count }})</span>
        </div>
      @empty
        <p class="text-slate-500">No options available</p>
      @endforelse
    </div>
  @empty
    <p class="text-slate-500">No polls available yet</p>
  @endforelse
</div>
