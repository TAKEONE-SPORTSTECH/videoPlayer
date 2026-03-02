<?php

namespace Database\Seeders;

use App\Models\TaekwondoMatch;
use App\Models\Fighter;
use App\Models\MatchEvent;
use App\Models\CoachNote;
use App\Models\Comment;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ---- Match ----
        $match = TaekwondoMatch::create([
            'title'          => 'Taekwondo Finals',
            'video_url'      => 'https://youtu.be/n4KVNSt_Tv4?t=109',
            'event_name'     => 'Championship 2026',
            'event_logo'     => 'https://picsum.photos/seed/event-logo/200/200',
            'match_number'   => 103,
            'court'          => 'Court 2',
            'division'       => 'Final • Male -63kg division',
            'venue'          => 'Manama Sports Hall',
            'venue_url'      => 'https://maps.google.com/?q=Manama+Sports+Hall+Bahrain',
            'scoring_system' => 'Electronic scoring system (PSS & head‑gear) • Video replay available for head kicks and gam-jeom appeals',
            'blue_score'     => 7,
            'red_score'      => 5,
            'likes_count'    => 1300,
            'dislikes_count' => 103,
            'center_referee' => 'M. Al‑Khalifa',
            'description'    => "This Male U18 -63kg final features three 2:00 rounds (with a golden point tie-breaker) showcasing a classic clash of styles: Blue drives the action with relentless pressure, body kicks, and ring control, while Red utilizes angle changes to set up tactical head-shot counters.\n\nWhen analyzing the replay, coaches and athletes should focus on distance management and guard resets immediately following exchanges, specifically noting how conceding points affects a fighter's momentum and leads to hesitation.\n\nCoaches can also focus on corner instructions between rounds, the timing of tactical time-outs, and how often each athlete follows the game plan under fatigue in the closing 30 seconds of every round.",
        ]);

        // ---- Fighters ----
        $blue = Fighter::create([
            'match_id'     => $match->id,
            'corner'       => 'blue',
            'name'         => 'Ali Mohammed',
            'team'         => 'Blue Dragons Club',
            'country'      => 'Bahrain',
            'country_flag' => '🇧🇭',
            'photo'        => 'https://picsum.photos/seed/blue-competitor/200/260',
            'club_logo'    => 'https://picsum.photos/seed/blue-logo/160/160',
        ]);

        $red = Fighter::create([
            'match_id'     => $match->id,
            'corner'       => 'red',
            'name'         => 'Omar Al‑Khaled',
            'team'         => 'Red Tigers TKD',
            'country'      => 'Saudi Arabia',
            'country_flag' => '🇸🇦',
            'photo'        => 'https://picsum.photos/seed/red-competitor/200/260',
            'club_logo'    => 'https://picsum.photos/seed/red-logo/160/160',
        ]);

        // ---- Match Events ----
        MatchEvent::create([
            'match_id'    => $match->id,
            'fighter_id'  => $blue->id,
            'round'       => 1,
            'type'        => 'point',
            'time_start'  => 20,
            'score_delta' => 1,
            'label'       => 'Blue body kick (1 pt)',
            'note'        => 'Score 1 – 0 • Clean contact.',
        ]);
        MatchEvent::create([
            'match_id'    => $match->id,
            'fighter_id'  => $blue->id,
            'round'       => 1,
            'type'        => 'point',
            'time_start'  => 45,
            'score_delta' => 1,
            'label'       => 'Blue scores body kick',
            'note'        => 'Score 2 – 0 • Judge: Central.',
        ]);
        MatchEvent::create([
            'match_id'    => $match->id,
            'fighter_id'  => $red->id,
            'round'       => 2,
            'type'        => 'point',
            'time_start'  => 90,
            'score_delta' => 3,
            'label'       => 'Red head kick (3 pts)',
            'note'        => 'Score 2 – 3 • Video replay requested.',
        ]);

        // ---- Coach Notes ----
        CoachNote::create([
            'match_id'   => $match->id,
            'fighter_id' => $blue->id,
            'emoji'      => '🔥',
            'time_start' => 32,
            'time_end'   => 50,
            'title'      => 'Good pressure, but guard too low after first kick',
            'note'       => 'Hands drop after scoring, drill guard recovery immediately.',
            'priority'   => 'high',
            'coach_name' => 'Coach Ahmed',
        ]);
        CoachNote::create([
            'match_id'   => $match->id,
            'emoji'      => '🤔',
            'time_start' => 125,
            'time_end'   => 140,
            'title'      => 'Missed counter opportunity',
            'note'       => 'Great angle, but no follow up. Use this clip to discuss risk vs reward.',
            'priority'   => 'medium',
            'coach_name' => 'Coach Sara',
        ]);
        CoachNote::create([
            'match_id'   => $match->id,
            'fighter_id' => $blue->id,
            'emoji'      => '😄',
            'time_start' => 205,
            'title'      => 'Excellent angle change and follow-up',
            'note'       => 'Save as positive highlight, ideal example of exit and re-entry after scoring.',
            'priority'   => 'low',
            'coach_name' => 'Coach Ahmed',
        ]);

        // ---- Comments ----
        $c1 = Comment::create([
            'match_id'    => $match->id,
            'author_name' => 'Viewer_21',
            'author_avatar' => 'https://picsum.photos/seed/user1/80/80',
            'link_type'   => 'range',
            'time_start'  => 32,
            'time_end'    => 50,
            'content'     => 'Love how Blue keeps pressure here, but you can see the guard dropping right after scoring.',
            'likes_count' => 12,
        ]);
        Comment::create([
            'match_id'    => $match->id,
            'parent_id'   => $c1->id,
            'author_name' => 'Coach Ahmed',
            'author_avatar' => 'https://picsum.photos/seed/coach-ahmed/80/80',
            'link_type'   => 'video',
            'content'     => 'Exactly. This is the clip we use in training when we talk about "score and cover".',
            'likes_count' => 5,
        ]);
        Comment::create([
            'match_id'    => $match->id,
            'author_name' => 'TKDfan',
            'author_avatar' => 'https://picsum.photos/seed/user2/80/80',
            'link_type'   => 'video',
            'content'     => 'Great match overall, both fighters stayed active until the last seconds. Respect to both teams.',
            'likes_count' => 5,
        ]);
    }
}
