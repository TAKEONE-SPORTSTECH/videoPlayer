<aside class="events-sidebar" id="eventsSidebar">
  <div class="events-sidebar-header">
    <h3>Match events</h3>
    <button class="close-btn" id="closeSidebar">&times;</button>
  </div>

  <div class="tab-header">
    <button class="tab-button active" data-tab="official">Points</button>
    <button class="tab-button" data-tab="review">Coach review</button>
  </div>

  <div class="tab-panels">
    {{-- ===== OFFICIAL EVENTS ===== --}}
    <div class="tab-panel active" id="tab-official">
      <div class="panel-section-header">
        <div class="section-label">Rounds &amp; points</div>
        <button class="btn-icon" type="button" id="openPointsModal" title="Add point / foul">➕</button>
      </div>

      <div class="event-list" id="officialEvents">
        @forelse($eventsByRound as $round => $events)
          <div class="round-marker">ROUND {{ $round }}</div>
          @foreach($events as $event)
          <div class="event-item" data-time-start="{{ $event->time_start }}"
               @if($event->time_end) data-time-end="{{ $event->time_end }}" @endif>
            <div class="event-time">{{ $event->formattedTime() }}</div>
            <div>
              <div class="event-label">
                {{ $event->label }}
                @if($event->fighter)
                  <span class="pill pill-{{ $event->fighter->corner }}">{{ ucfirst($event->fighter->corner) }}</span>
                @endif
              </div>
              <div class="event-meta">
                Round {{ $event->round }}
                @if($event->note)• {{ $event->note }}@endif
              </div>
            </div>
          </div>
          @endforeach
        @empty
          <p class="empty-state">No events recorded yet.</p>
        @endforelse
      </div>
    </div>

    {{-- ===== COACH REVIEW ===== --}}
    <div class="tab-panel" id="tab-review">
      <div class="panel-section-header">
        <div class="section-label">Private notes</div>
        <button class="btn-icon" type="button" id="openCoachModalFromSidebar" title="Add coach note">➕</button>
      </div>

      <div class="event-list" id="reviewEvents">
        @forelse($match->coachNotes as $note)
        <div class="event-item" data-time-start="{{ $note->time_start }}"
             @if($note->time_end) data-time-end="{{ $note->time_end }}" @endif>
          <div class="note-icon">
            <div class="note-emoji">{{ $note->emoji }}</div>
            <div class="event-time">{{ $note->formattedTimeRange() }}</div>
          </div>
          <div>
            <div class="event-label">{{ $note->title }}</div>
            <div class="event-meta">{{ $note->coach_name }} • {{ $note->note }}</div>
          </div>
        </div>
        @empty
          <p class="empty-state">No coach notes yet.</p>
        @endforelse
      </div>
    </div>
  </div>
</aside>
