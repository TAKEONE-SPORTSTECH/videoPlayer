<?php

namespace App\Models;

use App\Traits\FormatsTime;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Comment extends Model
{
    use HasFactory, FormatsTime;
    protected $fillable = [
        'match_id', 'parent_id', 'author_name', 'author_avatar',
        'link_type', 'time_start', 'time_end', 'content', 'likes_count',
    ];

    public function match(): BelongsTo
    {
        return $this->belongsTo(TaekwondoMatch::class, 'match_id');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Comment::class, 'parent_id');
    }

    public function replies(): HasMany
    {
        return $this->hasMany(Comment::class, 'parent_id')->latest();
    }

    public function formattedTimestamp(): string
    {
        if ($this->link_type === 'video') {
            return 'full video';
        }
        if ($this->link_type === 'range' && $this->time_end) {
            return $this->secondsToTimecode($this->time_start) . '–' . $this->secondsToTimecode($this->time_end);
        }
        return $this->secondsToTimecode($this->time_start ?? 0);
    }
}
