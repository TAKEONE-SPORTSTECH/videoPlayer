<?php

namespace App\Models;

use App\Traits\FormatsTime;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CoachNote extends Model
{
    use FormatsTime;
    protected $fillable = [
        'match_id', 'fighter_id', 'emoji',
        'time_start', 'time_end',
        'title', 'note', 'priority', 'coach_name',
    ];

    public function match(): BelongsTo
    {
        return $this->belongsTo(TaekwondoMatch::class, 'match_id');
    }

    public function fighter(): BelongsTo
    {
        return $this->belongsTo(Fighter::class);
    }

    public function formattedTimeRange(): string
    {
        if ($this->time_end) {
            return '@' . $this->secondsToTimecode($this->time_start) . '–' . $this->secondsToTimecode($this->time_end);
        }
        return '@' . $this->secondsToTimecode($this->time_start);
    }
}
