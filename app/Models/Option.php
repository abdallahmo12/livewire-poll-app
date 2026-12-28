<?php

namespace App\Models;

use Database\Factories\OptionFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Validation\ValidationException;

class Option extends Model
{
    /** @use HasFactory<OptionFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'poll_id',
        'name',
    ];

    protected static function booted(): void
    {
        static::saving(function (Option $option): void {
            $name = is_string($option->name) ? trim($option->name) : '';

            if ($name === '') {
                throw ValidationException::withMessages([
                    'name' => 'The name field is required.',
                ]);
            }

            $option->name = $name;

            if (! $option->poll_id || ! Poll::query()->whereKey($option->poll_id)->exists()) {
                throw ValidationException::withMessages([
                    'poll_id' => 'The option must belong to an existing poll.',
                ]);
            }
        });
    }

    public function poll(): BelongsTo
    {
        return $this->belongsTo(Poll::class);
    }

    public function votes(): HasMany
    {
        return $this->hasMany(Vote::class);
    }
}
