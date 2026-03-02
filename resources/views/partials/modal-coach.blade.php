<div class="modal-backdrop" id="coachModal">
  <div class="modal" role="dialog" aria-modal="true">
    <div class="modal-header">
      <h3>📝 Coach Private Note</h3>
      <button class="modal-close" id="closeCoachModal" aria-label="Close">&times;</button>
    </div>
    <div class="modal-hint">
      Add a private note for coaching purposes. Only visible to coaches.
    </div>

    <form method="POST" action="{{ route('matches.coach-notes.store', $match) }}">
      @csrf
      <input type="hidden" name="emoji" id="coachEmoji" value="🔥" />

      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Reaction</label>
          <div class="emoji-select">
            @foreach(['🔥','🤔','😄','💪','⚠️'] as $i => $emoji)
            <button type="button" class="{{ $i === 0 ? 'active' : '' }}" onclick="setCoachEmoji('{{ $emoji }}',this)">{{ $emoji }}</button>
            @endforeach
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Time Range (seconds)</label>
          <div class="time-range">
            <span>From</span>
            <input type="number" name="time_start" placeholder="32" min="0" required />
            <span>To</span>
            <input type="number" name="time_end" placeholder="50" min="0" />
          </div>
        </div>
      </div>

      <div class="form-group">
        <label class="form-label">Note Title</label>
        <input type="text" name="title" placeholder="e.g. Good pressure, guard dropping..." required />
      </div>

      <div class="form-group form-group-mt">
        <label class="form-label">Detailed Note</label>
        <textarea name="note" placeholder="Describe what happened, what to work on, tactical observations..." required></textarea>
      </div>

      <div class="form-row form-group-mt">
        <div class="form-group">
          <label class="form-label">Fighter</label>
          <select name="fighter_id">
            <option value="">Both Fighters</option>
            @if($blue)<option value="{{ $blue->id }}">Blue – {{ $blue->name }}</option>@endif
            @if($red)<option value="{{ $red->id }}">Red – {{ $red->name }}</option>@endif
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Priority</label>
          <select name="priority">
            <option value="high">🔴 High Priority</option>
            <option value="medium" selected>🟡 Medium</option>
            <option value="low">🟢 Low</option>
          </select>
        </div>
      </div>

      <div class="form-group form-group-mt">
        <label class="form-label">Coach Name</label>
        <input type="text" name="coach_name" placeholder="e.g. Coach Ahmed" required />
      </div>

      <div class="modal-actions">
        <button class="btn-secondary" type="button" id="cancelCoachModal">Cancel</button>
        <button class="btn-primary" type="submit">Save Note</button>
      </div>
    </form>
  </div>
</div>

<script>
function setCoachEmoji(emoji, btn) {
  document.getElementById('coachEmoji').value = emoji;
  btn.closest('.emoji-select').querySelectorAll('button').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');
}
</script>
