<?php

namespace Tests\Unit;

use App\Models\CoachNote;
use App\Models\Comment;
use App\Models\MatchEvent;
use App\Models\TaekwondoMatch;
use Tests\TestCase;

class ModelMethodsTest extends TestCase
{
    // ---- TaekwondoMatch::isYoutube() ----

    public function test_youtube_dot_com_url_is_youtube(): void
    {
        $match = new TaekwondoMatch(['video_url' => 'https://www.youtube.com/watch?v=abc123']);
        $this->assertTrue($match->isYoutube());
    }

    public function test_youtu_be_url_is_youtube(): void
    {
        $match = new TaekwondoMatch(['video_url' => 'https://youtu.be/abc123']);
        $this->assertTrue($match->isYoutube());
    }

    public function test_mp4_url_is_not_youtube(): void
    {
        $match = new TaekwondoMatch(['video_url' => 'https://example.com/video.mp4']);
        $this->assertFalse($match->isYoutube());
    }

    // ---- TaekwondoMatch::youtubeId() ----

    public function test_youtube_id_from_watch_url(): void
    {
        $match = new TaekwondoMatch(['video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ']);
        $this->assertSame('dQw4w9WgXcQ', $match->youtubeId());
    }

    public function test_youtube_id_from_short_url(): void
    {
        $match = new TaekwondoMatch(['video_url' => 'https://youtu.be/dQw4w9WgXcQ']);
        $this->assertSame('dQw4w9WgXcQ', $match->youtubeId());
    }

    // ---- TaekwondoMatch::youtubeStart() ----

    public function test_youtube_start_extracts_t_parameter(): void
    {
        $match = new TaekwondoMatch(['video_url' => 'https://youtu.be/abc?t=109']);
        $this->assertSame(109, $match->youtubeStart());
    }

    public function test_youtube_start_returns_zero_when_absent(): void
    {
        $match = new TaekwondoMatch(['video_url' => 'https://youtu.be/abc']);
        $this->assertSame(0, $match->youtubeStart());
    }

    // ---- MatchEvent::formattedTime() ----

    public function test_event_formatted_time(): void
    {
        $event = new MatchEvent(['time_start' => 90]);
        $this->assertSame('1:30', $event->formattedTime());
    }

    public function test_event_formatted_time_pads_seconds(): void
    {
        $event = new MatchEvent(['time_start' => 65]);
        $this->assertSame('1:05', $event->formattedTime());
    }

    // ---- CoachNote::formattedTimeRange() ----

    public function test_coach_note_range_with_end_time(): void
    {
        $note = new CoachNote(['time_start' => 32, 'time_end' => 50]);
        $this->assertSame('@0:32–0:50', $note->formattedTimeRange());
    }

    public function test_coach_note_range_without_end_time(): void
    {
        $note = new CoachNote(['time_start' => 205, 'time_end' => null]);
        $this->assertSame('@3:25', $note->formattedTimeRange());
    }

    // ---- Comment::formattedTimestamp() ----

    public function test_comment_timestamp_for_full_video(): void
    {
        $comment = new Comment(['link_type' => 'video', 'time_start' => null]);
        $this->assertSame('full video', $comment->formattedTimestamp());
    }

    public function test_comment_timestamp_for_single_timestamp(): void
    {
        $comment = new Comment(['link_type' => 'timestamp', 'time_start' => 45, 'time_end' => null]);
        $this->assertSame('0:45', $comment->formattedTimestamp());
    }

    public function test_comment_timestamp_for_range(): void
    {
        $comment = new Comment(['link_type' => 'range', 'time_start' => 32, 'time_end' => 50]);
        $this->assertSame('0:32–0:50', $comment->formattedTimestamp());
    }
}
