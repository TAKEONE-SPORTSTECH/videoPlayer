<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TaekwondoMatch extends Model
{
    use HasFactory;
    protected $table = 'matches';

    protected $fillable = [
        'title', 'video_url', 'event_name', 'event_logo',
        'match_number', 'court', 'division',
        'venue', 'venue_url', 'scoring_system',
        'blue_score', 'red_score',
        'likes_count', 'dislikes_count',
        'center_referee', 'description',
    ];

    public function fighters(): HasMany
    {
        return $this->hasMany(Fighter::class, 'match_id');
    }

    public function blueFighter(): ?Fighter
    {
        return $this->fighters()->where('corner', 'blue')->first();
    }

    public function redFighter(): ?Fighter
    {
        return $this->fighters()->where('corner', 'red')->first();
    }

    public function events(): HasMany
    {
        return $this->hasMany(MatchEvent::class, 'match_id')->orderBy('time_start');
    }

    public function coachNotes(): HasMany
    {
        return $this->hasMany(CoachNote::class, 'match_id')->orderBy('time_start');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class, 'match_id')
                    ->whereNull('parent_id')
                    ->with('replies')
                    ->latest();
    }

    public function isYoutube(): bool
    {
        return str_contains($this->video_url, 'youtube.com')
            || str_contains($this->video_url, 'youtu.be');
    }

    public function youtubeId(): ?string
    {
        if (!$this->isYoutube()) return null;
        preg_match('/(?:v=|youtu\.be\/|embed\/)([a-zA-Z0-9_-]{11})/', $this->video_url, $m);
        return $m[1] ?? null;
    }

    public function youtubeStart(): int
    {
        preg_match('/[?&](?:t|start)=(\d+)/', $this->video_url, $m);
        return (int) ($m[1] ?? 0);
    }
}
