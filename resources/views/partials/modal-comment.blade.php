<div class="modal-backdrop" id="commentModal">
  <div class="modal" role="dialog" aria-modal="true">
    <div class="modal-header">
      <h3>💬 Add Comment</h3>
      <button class="modal-close" id="closeCommentModal" aria-label="Close">&times;</button>
    </div>
    <div class="modal-hint">
      Choose how you want to link this comment: whole video, a single time stamp, or a time range.
    </div>

    <form method="POST" action="{{ route('matches.comments.store', $match) }}">
      @csrf
      <input type="hidden" name="link_type" id="commentLinkType" value="video" />

      <div class="comment-row">
        <div class="comment-timestamp-type">
          <span>Link type:</span>
          <button type="button" class="active" onclick="setLinkType('video',this)">Video</button>
          <button type="button" onclick="setLinkType('timestamp',this)">Time stamp</button>
          <button type="button" onclick="setLinkType('range',this)">Time range</button>
        </div>
      </div>

      <div class="comment-row" id="commentTimeRow" style="display:none">
        <div class="time-range">
          <span>From</span>
          <input type="number" name="time_start" id="commentTimeStart" placeholder="45" min="0" />
          <span id="commentTimeTo" style="display:none">To</span>
          <input type="number" name="time_end" id="commentTimeEnd" placeholder="70" min="0" style="display:none" />
        </div>
      </div>

      <div class="form-group">
        <label class="form-label">Your name</label>
        <input type="text" name="author_name" placeholder="e.g. Coach Ahmed" required />
      </div>

      <div class="form-group form-group-mt">
        <label class="form-label">Comment</label>
        <textarea name="content" placeholder="Share your thoughts about this match or this moment..." required></textarea>
      </div>

      <div class="modal-actions">
        <button class="btn-secondary" type="button" id="cancelCommentModal">Cancel</button>
        <button class="btn-primary" type="submit">Post Comment</button>
      </div>
    </form>
  </div>
</div>

<script>
function setLinkType(type, btn) {
  document.getElementById('commentLinkType').value = type;
  btn.closest('.comment-timestamp-type').querySelectorAll('button').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');
  const row  = document.getElementById('commentTimeRow');
  const toEl = document.getElementById('commentTimeTo');
  const endEl= document.getElementById('commentTimeEnd');
  if (type === 'video') { row.style.display='none'; }
  else { row.style.display='flex'; toEl.style.display = endEl.style.display = (type==='range'?'':'none'); }
}
</script>
