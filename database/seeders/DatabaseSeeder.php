<?php

namespace Database\Seeders;

use App\Models\Option;
use App\Models\Poll;
use App\Models\User;
use App\Models\Vote;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        $firstPoll = Poll::factory()->create();
        $secondPoll = Poll::factory()->create();

        $options = Option::factory()
            ->count(2)
            ->for($firstPoll)
            ->create()
            ->concat(
                Option::factory()
                    ->count(4)
                    ->for($secondPoll)
                    ->create()
            );

        foreach ($options as $option) {
            Vote::factory()->create([
                'poll_id' => $option->poll_id,
                'option_id' => $option->id,
            ]);
        }
    }
}
