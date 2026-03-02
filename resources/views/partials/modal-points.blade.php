<div class="modal-backdrop" id="pointsModal">
  <div class="modal" role="dialog" aria-modal="true">
    <div class="modal-header">
      <h3>🥋 Register Point / Foul</h3>
      <button class="modal-close" id="closePointsModal" aria-label="Close">&times;</button>
    </div>
    <div class="modal-hint">
      Select the round, fighter, and whether this is a point or a foul, then set the time and impact on the score.
    </div>

    <form method="POST" action="{{ route('matches.events.store', $match) }}">
      @csrf
      <input type="hidden" name="type" id="eventType" value="point" />

      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Type</label>
          <div class="emoji-select">
            <button type="button" data-type="point" class="active" onclick="setEventType('point',this)">🥋</button>
            <button type="button" data-type="foul" onclick="setEventType('foul',this)">⚠️</button>
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Round / Fighter</label>
          <div class="select-row">
            <select name="round">
              <option value="1">Round 1</option>
              <option value="2">Round 2</option>
              <option value="3">Round 3</option>
            </select>
            <select name="fighter_id">
              <option value="">— Fighter —</option>
              @if($blue)<option value="{{ $blue->id }}">Blue – {{ $blue->name }}</option>@endif
              @if($red)<option value="{{ $red->id }}">Red – {{ $red->name }}</option>@endif
            </select>
          </div>
        </div>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Time (seconds)</label>
          <div class="time-range">
            <span>At</span>
            <input type="number" name="time_start" placeholder="72" min="0" required />
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Score delta</label>
          <div class="time-range">
            <span>Δ</span>
            <input type="number" name="score_delta" placeholder="+1" value="1" />
          </div>
        </div>
      </div>

      <div class="form-group">
        <label class="form-label">Label</label>
        <input type="text" name="label" placeholder="e.g. Blue body kick (1 pt)" required />
      </div>

      <div class="form-group form-group-mt">
        <label class="form-label">Note (optional)</label>
        <textarea name="note" placeholder="e.g. body kick scored, gam-jeom for pushing, etc."></textarea>
      </div>

      <div class="modal-actions">
        <button class="btn-secondary" type="button" id="cancelPointsModal">Cancel</button>
        <button class="btn-primary" type="submit">Add Event</button>
      </div>
    </form>
  </div>
</div>

<script>
function setEventType(type, btn) {
  document.getElementById('eventType').value = type;
  btn.closest('.emoji-select').querySelectorAll('button').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');
}
</script>
