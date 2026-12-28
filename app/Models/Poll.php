<?php

namespace App\Models;

use Database\Factories\PollFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Validation\ValidationException;

class Poll extends Model
{
    /** @use HasFactory<PollFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'title',
    ];

    protected static function booted(): void
    {
        static::saving(function (Poll $poll): void {
            $title = is_string($poll->title) ? trim($poll->title) : '';

            if ($title === '') {
                throw ValidationException::withMessages([
                    'title' => 'The title field is required.',
                ]);
            }

            $poll->title = $title;
        });
    }

    public function options(): HasMany
    {
        return $this->hasMany(Option::class);
    }
}
