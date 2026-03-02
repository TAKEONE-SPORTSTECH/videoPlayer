<?php

namespace App\Models;

use App\Traits\FormatsTime;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MatchEvent extends Model
{
    use FormatsTime;
    protected $fillable = [
        'match_id', 'fighter_id', 'round', 'type',
        'time_start', 'time_end', 'score_delta', 'label', 'note',
    ];

    public function match(): BelongsTo
    {
        return $this->belongsTo(TaekwondoMatch::class, 'match_id');
    }

    public function fighter(): BelongsTo
    {
        return $this->belongsTo(Fighter::class);
    }

    public function formattedTime(): string
    {
        return $this->secondsToTimecode($this->time_start);
    }
}
