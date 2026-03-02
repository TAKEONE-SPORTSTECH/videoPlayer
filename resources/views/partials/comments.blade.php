<section class="comments-panel">
  <div class="comments-panel-header">
    <h3>Comments &amp; replies</h3>
    <button class="add-comment-btn" type="button" id="openCommentModal">
      💬 Add Comment
    </button>
  </div>

  <div class="comments-list">
    @forelse($match->comments as $comment)
    <div class="comment-item">
      <div class="comment-avatar">
        @if($comment->author_avatar)
          <img src="{{ $comment->author_avatar }}" alt="{{ $comment->author_name }}" />
        @else
          <img src="https://ui-avatars.com/api/?name={{ urlencode($comment->author_name) }}&background=1e1e1e&color=f1f1f1&size=80" alt="{{ $comment->author_name }}" />
        @endif
      </div>
      <div class="comment-body">
        <div class="comment-header-line">
          <span class="comment-author">{{ $comment->author_name }}</span>
          <span>•</span>
          <span>{{ $comment->created_at->diffForHumans() }}</span>
          <span>•</span>
          <span class="comment-time-chip">{{ $comment->formattedTimestamp() }}</span>
        </div>
        <div class="comment-content">{{ $comment->content }}</div>
        <div class="comment-actions">
          <button type="button" class="reply-toggle-btn" data-reply-target="reply-form-{{ $comment->id }}">Reply</button>
          <span>{{ $comment->likes_count }} likes</span>
        </div>

        <div id="reply-form-{{ $comment->id }}" class="reply-form" style="display:none;">
          <form method="POST" action="{{ route('matches.comments.store', $match) }}">
            @csrf
            <input type="hidden" name="parent_id" value="{{ $comment->id }}">
            <input type="hidden" name="link_type" value="video">
            <div class="reply-form-inner">
              <input type="text" name="author_name" placeholder="Your name" required
                     class="reply-input reply-input--name">
              <input type="text" name="content" placeholder="Write a reply…" required
                     class="reply-input reply-input--content">
              <button type="submit" class="btn-primary btn-sm">Reply</button>
              <button type="button" class="reply-cancel-btn btn-secondary btn-sm"
                      data-reply-target="reply-form-{{ $comment->id }}">✕</button>
            </div>
          </form>
        </div>

        @foreach($comment->replies as $reply)
        <div class="reply-item">
          <strong>{{ $reply->author_name }}:</strong> {{ $reply->content }}
        </div>
        @endforeach
      </div>
    </div>
    @empty
    <p class="empty-state">No comments yet. Be the first to comment!</p>
    @endforelse
  </div>
</section>
