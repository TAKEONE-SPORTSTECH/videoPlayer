<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCoachNoteRequest;
use App\Http\Requests\StoreCommentRequest;
use App\Http\Requests\StoreEventRequest;
use App\Models\TaekwondoMatch;

class VideoController extends Controller
{
    public function show(TaekwondoMatch $match)
    {
        $match->load([
            'fighters',
            'events.fighter',
            'coachNotes.fighter',
            'comments.replies',
        ]);

        $blue = $match->fighters->firstWhere('corner', 'blue');
        $red  = $match->fighters->firstWhere('corner', 'red');

        $eventsByRound = $match->events->groupBy('round');

        return view('video.show', compact('match', 'blue', 'red', 'eventsByRound'));
    }

    public function storeComment(StoreCommentRequest $request, TaekwondoMatch $match)
    {
        $match->comments()->create($request->validated() + ['match_id' => $match->id]);

        return back()->with('success', 'Comment posted!');
    }

    public function storeEvent(StoreEventRequest $request, TaekwondoMatch $match)
    {
        $match->events()->create($request->validated());

        return back()->with('success', 'Event added!');
    }

    public function storeCoachNote(StoreCoachNoteRequest $request, TaekwondoMatch $match)
    {
        $match->coachNotes()->create($request->validated());

        return back()->with('success', 'Note saved!');
    }

    public function like(TaekwondoMatch $match)
    {
        $match->increment('likes_count');

        return response()->json(['likes_count' => $match->fresh()->likes_count]);
    }

    public function dislike(TaekwondoMatch $match)
    {
        $match->increment('dislikes_count');

        return response()->json(['dislikes_count' => $match->fresh()->dislikes_count]);
    }
}
