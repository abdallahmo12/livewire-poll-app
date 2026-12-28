<?php

namespace App\Livewire;

use App\Models\Poll;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

class CreatePoll extends Component
{
    public string $title = '';

    public array $options = [''];

    // Not kept between requests, so the confirmation shows only right after saving.
    protected bool $pollCreated = false;

    protected function rules(): array
    {
        return [
            'title' => 'required|min:3|max:255',
            'options' => 'required|array|min:1|max:10',
            'options.*' => 'required|min:3|max:255',
        ];
    }

    protected function messages(): array
    {
        return [
            'options.required' => 'At least one option is required.',
            'options.max' => 'At most 10 options are allowed.',
        ];
    }

    protected function validationAttributes(): array
    {
        $attributes = ['title' => 'Poll Title'];

        // Name rows by position, as their labels do; keys can have gaps.
        foreach (array_keys($this->options) as $position => $key) {
            $attributes["options.$key"] = 'Option '.($position + 1);
        }

        return $attributes;
    }

    protected function prepareForValidation($attributes): array
    {
        // Livewire requests skip Laravel's TrimStrings middleware.
        $trim = fn ($value) => is_string($value) ? trim($value) : $value;

        $attributes['title'] = $trim($attributes['title']);
        $attributes['options'] = array_map($trim, $attributes['options']);

        return $attributes;
    }

    public function updated(string $property): void
    {
        $this->validateOnly($property);
    }

    public function addOption(): void
    {
        $options = $this->options;
        $options[] = '';

        // Throws at the limit, so the row is not added and the message shows.
        $this->validateOnly('options', dataOverrides: ['options' => $options]);

        $this->options = $options;
    }

    public function removeOption(int $index): void
    {
        // Keys are not re-indexed, so every row keeps its own wire:key and value.
        unset($this->options[$index]);
        $this->resetErrorBag("options.$index");
        $this->renumberOptionErrors();

        // Last, because it throws when no options are left.
        $this->validateOnly('options');
    }

    public function createPoll(): void
    {
        $validated = $this->validate();

        DB::transaction(function () use ($validated): void {
            Poll::create(['title' => $validated['title']])
                ->options()
                ->createMany(array_map(fn ($name) => ['name' => $name], $validated['options']));
        });

        $this->reset('title', 'options');
        $this->pollCreated = true;
        $this->dispatch('poll-created');
    }

    public function render()
    {
        return view('livewire.create-poll', ['pollCreated' => $this->pollCreated]);
    }

    /**
     * Error text is stored with the old option number, so check those rows again.
     */
    private function renumberOptionErrors(): void
    {
        foreach (array_keys($this->options) as $key) {
            if (! $this->getErrorBag()->has("options.$key")) {
                continue;
            }

            try {
                $this->validateOnly("options.$key");
            } catch (ValidationException $e) {
                $this->setErrorBag($e->validator->errors());
            }
        }
    }
}
