<?php

namespace App\Models;

use Database\Factories\VoteFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Validation\ValidationException;

class Vote extends Model
{
    /** @use HasFactory<VoteFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'poll_id',
        'option_id',
    ];

    protected static function booted(): void
    {
        static::saving(function (Vote $vote): void {
            if (! $vote->poll_id || ! Poll::query()->whereKey($vote->poll_id)->exists()) {
                throw ValidationException::withMessages([
                    'poll_id' => 'The vote must belong to an existing poll.',
                ]);
            }

            $option = $vote->option_id
                ? Option::query()->find($vote->option_id)
                : null;

            if (! $option) {
                throw ValidationException::withMessages([
                    'option_id' => 'The vote must belong to an existing option.',
                ]);
            }

            if ((int) $option->poll_id !== (int) $vote->poll_id) {
                throw ValidationException::withMessages([
                    'option_id' => 'The option must belong to the vote poll.',
                ]);
            }
        });
    }

    public function option(): BelongsTo
    {
        return $this->belongsTo(Option::class);
    }

    public function poll(): BelongsTo
    {
        return $this->belongsTo(Poll::class);
    }
}
