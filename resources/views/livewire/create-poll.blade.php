<div>
  <h1 class="mb-6 text-2xl">Create Poll</h1>

  @if ($pollCreated)
    <p class="mb-4 text-green-700" role="status">Poll created</p>
  @endif

  {{-- Not a <form>, so pressing Enter in a field does nothing. --}}
  <div>
    <div class="mb-4">
      <label for="title">Poll Title</label>
      <input type="text" id="title" wire:model.live="title">
      @error('title')
        <div class="error mt-1">{{ $message }}</div>
      @enderror
    </div>

    <button type="button" class="btn" wire:click="addOption">Add Option</button>
    @error('options')
      <div class="error mt-1">{{ $message }}</div>
    @enderror

    @foreach ($options as $index => $option)
      <div class="mt-4" wire:key="option-{{ $index }}">
        <label for="option-{{ $index }}">Option {{ $loop->iteration }}</label>

        <div class="flex gap-2">
          <input type="text" id="option-{{ $index }}" wire:model.live="options.{{ $index }}">
          <button type="button" class="btn" wire:click="removeOption({{ $index }})">Remove</button>
        </div>
        @error("options.$index")
          <div class="error mt-1">{{ $message }}</div>
        @enderror
      </div>
    @endforeach

    <button type="button" class="btn mt-4" wire:click="createPoll" wire:loading.attr="disabled"
      wire:target="createPoll">Create Poll</button>
  </div>
</div>
