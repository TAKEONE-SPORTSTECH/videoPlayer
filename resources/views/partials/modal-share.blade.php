<div class="modal-backdrop" id="shareModal">
  <div class="modal" role="dialog" aria-modal="true">
    <div class="modal-header">
      <h3>📤 Share this Match</h3>
      <button class="modal-close" id="closeShareModal" aria-label="Close">&times;</button>
    </div>
    <p class="share-description">Copy a link or share directly to your favorite apps.</p>
    <div class="share-options">
      <button class="share-pill" type="button" onclick="copyLink()">📋 <span>Copy link</span></button>
      <button class="share-pill" type="button" onclick="shareVia('whatsapp')">💬 <span>WhatsApp</span></button>
      <button class="share-pill" type="button" onclick="shareVia('twitter')">🐦 <span>Twitter / X</span></button>
      <button class="share-pill" type="button" onclick="shareVia('facebook')">📘 <span>Facebook</span></button>
    </div>
    <div class="share-link-wrapper">
      <span>Link</span>
      <input type="text" id="shareLinkInput" value="{{ url()->current() }}" readonly />
    </div>
    <div class="modal-actions">
      <button class="btn-secondary" type="button" id="cancelShareModal">Close</button>
    </div>
  </div>
</div>

<script>
function copyLink() {
  const input = document.getElementById('shareLinkInput');
  navigator.clipboard.writeText(input.value).then(() => alert('Link copied!'));
}
function shareVia(platform) {
  const url = encodeURIComponent(document.getElementById('shareLinkInput').value);
  const links = {
    whatsapp: 'https://wa.me/?text=' + url,
    twitter:  'https://twitter.com/intent/tweet?url=' + url,
    facebook: 'https://www.facebook.com/sharer/sharer.php?u=' + url,
  };
  window.open(links[platform], '_blank');
}
</script>
