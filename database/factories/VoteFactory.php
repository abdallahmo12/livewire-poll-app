<?php

namespace Database\Factories;

use App\Models\Option;
use App\Models\Vote;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Vote>
 */
class VoteFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'option_id' => null,
            'poll_id' => null,
        ];
    }

    public function configure(): static
    {
        return $this->afterMaking(function (Vote $vote): void {
            if (! $vote->option_id) {
                $option = Option::factory()->create();
                $vote->option_id = $option->id;
                $vote->poll_id = $option->poll_id;

                return;
            }

            if (! $vote->poll_id) {
                $vote->poll_id = Option::query()->findOrFail($vote->option_id)->poll_id;
            }
        });
    }
}
