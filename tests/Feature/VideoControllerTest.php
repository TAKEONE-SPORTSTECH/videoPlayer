<?php

namespace Tests\Feature;

use App\Models\Comment;
use App\Models\Fighter;
use App\Models\TaekwondoMatch;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VideoControllerTest extends TestCase
{
    use RefreshDatabase;

    // =========================================================
    // show
    // =========================================================

    public function test_match_page_returns_200(): void
    {
        $match = TaekwondoMatch::factory()->create();

        $this->get("/matches/{$match->id}")->assertStatus(200);
    }

    public function test_match_page_contains_title(): void
    {
        $match = TaekwondoMatch::factory()->create(['title' => 'Grand Final Test']);

        $this->get("/matches/{$match->id}")->assertSee('Grand Final Test');
    }

    public function test_missing_match_returns_404(): void
    {
        $this->get('/matches/99999')->assertStatus(404);
    }

    // =========================================================
    // storeComment
    // =========================================================

    public function test_store_comment_redirects_on_success(): void
    {
        $match = TaekwondoMatch::factory()->create();

        $this->post("/matches/{$match->id}/comments", [
            'author_name' => 'Test User',
            'link_type'   => 'video',
            'content'     => 'Great match!',
        ])->assertRedirect();
    }

    public function test_store_comment_saves_to_database(): void
    {
        $match = TaekwondoMatch::factory()->create();

        $this->post("/matches/{$match->id}/comments", [
            'author_name' => 'Test User',
            'link_type'   => 'video',
            'content'     => 'Great match!',
        ]);

        $this->assertDatabaseHas('comments', [
            'match_id'    => $match->id,
            'author_name' => 'Test User',
            'content'     => 'Great match!',
        ]);
    }

    public function test_store_comment_with_parent_id_saves_reply(): void
    {
        $match   = TaekwondoMatch::factory()->create();
        $parent  = Comment::factory()->create(['match_id' => $match->id]);

        $this->post("/matches/{$match->id}/comments", [
            'author_name' => 'Replier',
            'link_type'   => 'video',
            'content'     => 'I agree!',
            'parent_id'   => $parent->id,
        ]);

        $this->assertDatabaseHas('comments', [
            'match_id'  => $match->id,
            'parent_id' => $parent->id,
            'content'   => 'I agree!',
        ]);
    }

    public function test_store_comment_fails_without_required_fields(): void
    {
        $match = TaekwondoMatch::factory()->create();

        $this->post("/matches/{$match->id}/comments", [])
             ->assertSessionHasErrors(['author_name', 'link_type', 'content']);
    }

    public function test_store_comment_fails_with_invalid_link_type(): void
    {
        $match = TaekwondoMatch::factory()->create();

        $this->post("/matches/{$match->id}/comments", [
            'author_name' => 'Test',
            'link_type'   => 'invalid',
            'content'     => 'Hello',
        ])->assertSessionHasErrors('link_type');
    }

    // =========================================================
    // storeEvent
    // =========================================================

    public function test_store_event_redirects_on_success(): void
    {
        $match   = TaekwondoMatch::factory()->create();
        $fighter = Fighter::factory()->blue()->create(['match_id' => $match->id]);

        $this->post("/matches/{$match->id}/events", [
            'fighter_id'  => $fighter->id,
            'round'       => 1,
            'type'        => 'point',
            'time_start'  => 30,
            'score_delta' => 1,
            'label'       => 'Body kick',
        ])->assertRedirect();
    }

    public function test_store_event_saves_to_database(): void
    {
        $match = TaekwondoMatch::factory()->create();

        $this->post("/matches/{$match->id}/events", [
            'round'       => 2,
            'type'        => 'foul',
            'time_start'  => 60,
            'score_delta' => -1,
            'label'       => 'Gam-jeom',
        ]);

        $this->assertDatabaseHas('match_events', [
            'match_id' => $match->id,
            'round'    => 2,
            'type'     => 'foul',
            'label'    => 'Gam-jeom',
        ]);
    }

    public function test_store_event_fails_without_required_fields(): void
    {
        $match = TaekwondoMatch::factory()->create();

        $this->post("/matches/{$match->id}/events", [])
             ->assertSessionHasErrors(['round', 'type', 'time_start', 'score_delta', 'label']);
    }

    public function test_store_event_fails_with_invalid_round(): void
    {
        $match = TaekwondoMatch::factory()->create();

        $this->post("/matches/{$match->id}/events", [
            'round'       => 99,
            'type'        => 'point',
            'time_start'  => 10,
            'score_delta' => 1,
            'label'       => 'Kick',
        ])->assertSessionHasErrors('round');
    }

    // =========================================================
    // storeCoachNote
    // =========================================================

    public function test_store_coach_note_redirects_on_success(): void
    {
        $match = TaekwondoMatch::factory()->create();

        $this->post("/matches/{$match->id}/coach-notes", [
            'emoji'      => '🔥',
            'time_start' => 32,
            'title'      => 'Good pressure',
            'note'       => 'Hands drop after scoring.',
            'priority'   => 'high',
            'coach_name' => 'Coach Ahmed',
        ])->assertRedirect();
    }

    public function test_store_coach_note_saves_to_database(): void
    {
        $match = TaekwondoMatch::factory()->create();

        $this->post("/matches/{$match->id}/coach-notes", [
            'emoji'      => '🤔',
            'time_start' => 90,
            'title'      => 'Missed counter',
            'note'       => 'Great angle, no follow up.',
            'priority'   => 'medium',
            'coach_name' => 'Coach Sara',
        ]);

        $this->assertDatabaseHas('coach_notes', [
            'match_id'   => $match->id,
            'title'      => 'Missed counter',
            'coach_name' => 'Coach Sara',
        ]);
    }

    public function test_store_coach_note_fails_without_required_fields(): void
    {
        $match = TaekwondoMatch::factory()->create();

        $this->post("/matches/{$match->id}/coach-notes", [])
             ->assertSessionHasErrors(['emoji', 'time_start', 'title', 'note', 'priority', 'coach_name']);
    }

    public function test_store_coach_note_fails_with_invalid_priority(): void
    {
        $match = TaekwondoMatch::factory()->create();

        $this->post("/matches/{$match->id}/coach-notes", [
            'emoji'      => '🔥',
            'time_start' => 10,
            'title'      => 'Test',
            'note'       => 'Test note',
            'priority'   => 'urgent',
            'coach_name' => 'Coach',
        ])->assertSessionHasErrors('priority');
    }

    // =========================================================
    // like / dislike
    // =========================================================

    public function test_like_increments_count_and_returns_json(): void
    {
        $match = TaekwondoMatch::factory()->create(['likes_count' => 10]);

        $response = $this->post("/matches/{$match->id}/like");

        $response->assertOk()
                 ->assertJson(['likes_count' => 11]);

        $this->assertDatabaseHas('matches', ['id' => $match->id, 'likes_count' => 11]);
    }

    public function test_dislike_increments_count_and_returns_json(): void
    {
        $match = TaekwondoMatch::factory()->create(['dislikes_count' => 5]);

        $response = $this->post("/matches/{$match->id}/dislike");

        $response->assertOk()
                 ->assertJson(['dislikes_count' => 6]);

        $this->assertDatabaseHas('matches', ['id' => $match->id, 'dislikes_count' => 6]);
    }

    public function test_like_returns_json_content_type(): void
    {
        $match = TaekwondoMatch::factory()->create();

        $this->post("/matches/{$match->id}/like")
             ->assertHeader('Content-Type', 'application/json');
    }
}
