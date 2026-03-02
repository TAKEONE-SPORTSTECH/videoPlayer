@extends('layouts.app')

@section('title', $match->title)

@section('content')
<div class="page">

  {{-- ===== VIDEO PLAYER ===== --}}
  <div class="video-wrapper">
    <div class="events-controller">
      <button data-open-sidebar="both">Bookmarks</button>
    </div>

    @if($match->isYoutube())
      {{-- YouTube IFrame API target + custom controls overlay --}}
      <div id="ytWrapper" class="yt-wrapper">
        <div id="ytPlayer" class="yt-player"></div>

        <div class="controls" id="videoControls">
          <div class="progress-wrapper" id="progressWrapper">
            <div class="progress-bar" id="progressBar">
              <div class="progress-fill" id="progressFill"></div>
            </div>
            <div class="progress-handle" id="progressHandle"></div>
            <div id="bookmarkMarkers"></div>
          </div>
          <div class="controls-top">
            <button class="play-btn" id="playBtn">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor">
                <polygon points="5 3 19 12 5 21 5 3"></polygon>
              </svg>
            </button>
            <div class="time-labels">
              <span id="currentTime">0:00</span><span>/</span><span id="duration">0:00</span>
            </div>
            <div class="controls-right">
              <div class="volume-control">
                <button class="volume-btn" id="volumeBtn" title="Volume">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"></polygon>
                    <path d="M19.07 4.93a10 10 0 0 1 0 14.14M15.54 8.46a5 5 0 0 1 0 7.07"></path>
                  </svg>
                </button>
                <input type="range" class="volume-slider" id="volumeSlider" min="0" max="100" step="5" value="100">
              </div>
              <button class="fullscreen-btn" id="fullscreenBtn" title="Fullscreen">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <path d="M8 3H5a2 2 0 0 0-2 2v3m18 0V5a2 2 0 0 0-2-2h-3m0 18h3a2 2 0 0 0 2-2v-3M3 16v3a2 2 0 0 0 2 2h3"></path>
                </svg>
              </button>
            </div>
          </div>
        </div>
      </div>
    @else
      <video id="sportsVideo" src="{{ $match->video_url }}"></video>

      {{-- Custom controls — only for native video --}}
      <div class="controls" id="videoControls">
        <div class="progress-wrapper" id="progressWrapper">
          <div class="progress-bar" id="progressBar">
            <div class="progress-fill" id="progressFill"></div>
            <div class="progress-handle" id="progressHandle"></div>
            <div id="bookmarkMarkers"></div>
          </div>
        </div>
        <div class="controls-top">
          <button class="play-btn" id="playBtn">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor">
              <polygon points="5 3 19 12 5 21 5 3"></polygon>
            </svg>
          </button>
          <div class="time-labels">
            <span id="currentTime">0:00</span><span>/</span><span id="duration">0:00</span>
          </div>
          <div class="controls-right">
            <div class="volume-control">
              <button class="volume-btn" id="volumeBtn" title="Volume">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"></polygon>
                  <path d="M19.07 4.93a10 10 0 0 1 0 14.14M15.54 8.46a5 5 0 0 1 0 7.07"></path>
                </svg>
              </button>
              <input type="range" class="volume-slider" id="volumeSlider" min="0" max="100" step="5" value="100">
            </div>
            <button class="fullscreen-btn" id="fullscreenBtn" title="Fullscreen">
              <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M8 3H5a2 2 0 0 0-2 2v3m18 0V5a2 2 0 0 0-2-2h-3m0 18h3a2 2 0 0 0 2-2v-3M3 16v3a2 2 0 0 0 2 2h3"></path>
              </svg>
            </button>
          </div>
        </div>
      </div>
    @endif
  </div>

  {{-- ===== EVENT HEADER ===== --}}
  <div class="event-header">
    <div class="event-header-left">
      @if($match->event_logo)
      <div class="event-logo">
        <img src="{{ $match->event_logo }}" alt="Event logo" />
      </div>
      @endif
      <div class="event-text">
        <h1 class="title">
          {{ $match->title }}
          @if($blue)<span class="text-blue">{{ $blue->country_flag }} {{ $blue->name }}</span>@endif
          vs
          @if($red)<span class="text-red">{{ $red->country_flag }} {{ $red->name }}</span>@endif
        </h1>
        <a class="meta-link" href="/championship/{{ date('Y') }}">
          📍 {{ $match->event_name }}
          @if($match->match_number)• Match# {{ $match->match_number }}@endif
          @if($match->court)• {{ $match->court }}@endif
          @if($match->center_referee)• <span class="text-gold">{{ $match->center_referee }}</span>@endif
        </a>
      </div>
    </div>
    <div class="event-header-actions">
      <button class="action-btn" type="button" id="likeBtn" title="Like">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M14 9V5a3 3 0 0 0-3-3l-4 9v11h11.28a2 2 0 0 0 2-1.7l1.38-9a2 2 0 0 0-2-2.3zM7 22H4a2 2 0 0 1-2-2v-7a2 2 0 0 1 2-2h3"></path>
        </svg>
        <span>{{ number_format($match->likes_count) }}</span>
      </button>
      <button class="action-btn" type="button" id="dislikeBtn" title="Dislike">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M10 15v4a3 3 0 0 0 3 3l4-9V2H5.72a2 2 0 0 0-2 1.7l-1.38 9a2 2 0 0 0 2 2.3zm7-13h2.67A2.31 2.31 0 0 1 22 4v7a2.31 2.31 0 0 1-2.33 2H17"></path>
        </svg>
        <span>{{ number_format($match->dislikes_count) }}</span>
      </button>
      <button class="action-btn" type="button" id="shareVideoBtn" title="Share">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M4 12v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8"></path>
          <polyline points="16 6 12 2 8 6"></polyline>
          <line x1="12" y1="2" x2="12" y2="15"></line>
        </svg>
        <span>Share</span>
      </button>
      <button class="action-btn" type="button" id="saveBtn" title="Save">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"></path>
        </svg>
        <span>Save</span>
      </button>
    </div>
  </div>

  {{-- ===== COLLAPSIBLE DESCRIPTION + MATCH CARD ===== --}}
  <section class="description-panel">
    <button class="description-toggle" type="button" id="toggleDescription">
      <span id="descriptionToggleLabel">Show description</span>
      <span id="descriptionToggleIcon">▼</span>
    </button>

    <div class="description-body" id="descriptionBody">
      @include('partials.match-card', ['match' => $match, 'blue' => $blue, 'red' => $red])

      @if($match->description)
      <section class="markdown-body">
        <h2>Match Overview</h2>
        {!! nl2br(e($match->description)) !!}
      </section>
      @endif
    </div>
  </section>

  {{-- ===== COMMENTS ===== --}}
  @include('partials.comments', ['match' => $match])

</div>

{{-- ===== SIDEBAR ===== --}}
@include('partials.sidebar', ['match' => $match, 'eventsByRound' => $eventsByRound])
@endsection

{{-- ===== MODALS ===== --}}
@push('modals')
  @include('partials.modal-comment', ['match' => $match])
  @include('partials.modal-share', ['match' => $match])
  @include('partials.modal-points', ['match' => $match, 'blue' => $blue, 'red' => $red])
  @include('partials.modal-coach', ['match' => $match, 'blue' => $blue, 'red' => $red])
@endpush

{{-- ===== JAVASCRIPT ===== --}}
@push('scripts')
@if($match->isYoutube())
{{-- ================================================================
     YouTube IFrame API — custom controls
     ================================================================ --}}
<script>
  const svgPlay   = '<svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><polygon points="5 3 19 12 5 21 5 3"></polygon></svg>';
  const svgPause  = '<svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><rect x="6" y="4" width="4" height="16"></rect><rect x="14" y="4" width="4" height="16"></rect></svg>';
  const svgVolOn  = '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"></polygon><path d="M19.07 4.93a10 10 0 0 1 0 14.14M15.54 8.46a5 5 0 0 1 0 7.07"></path></svg>';
  const svgVolOff = '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"></polygon><line x1="23" y1="9" x2="17" y2="15"></line><line x1="17" y1="9" x2="23" y2="15"></line></svg>';

  const progressBar     = document.getElementById('progressBar');
  const progressWrapper = document.getElementById('progressWrapper');
  const progressFill    = document.getElementById('progressFill');
  const progressHandle  = document.getElementById('progressHandle');
  const currentTimeEl   = document.getElementById('currentTime');
  const durationEl      = document.getElementById('duration');
  const playBtn         = document.getElementById('playBtn');
  const volumeBtn       = document.getElementById('volumeBtn');
  const volumeSlider    = document.getElementById('volumeSlider');

  let ytPlayer, ytReady = false;

  // Must be defined before the API script fires
  window.onYouTubeIframeAPIReady = function () {
    ytPlayer = new YT.Player('ytPlayer', {
      videoId: '{{ $match->youtubeId() }}',
      playerVars: {
        start:          {{ $match->youtubeStart() }},
        controls:       0,
        rel:            0,
        modestbranding: 1,
        enablejsapi:    1,
        origin:         window.location.origin,
      },
      events: {
        onReady: function () {
          ytReady = true;
          durationEl.textContent = formatTime(ytPlayer.getDuration());
          renderBookmarks();
          setInterval(updateProgress, 300);
        },
        onStateChange: function (e) {
          playBtn.innerHTML = (e.data === YT.PlayerState.PLAYING) ? svgPause : svgPlay;
        },
      },
    });
  };

  // Load the IFrame API
  (function () {
    var s = document.createElement('script');
    s.src = 'https://www.youtube.com/iframe_api';
    document.head.appendChild(s);
  })();

  function updateProgress() {
    if (!ytReady) return;
    const cur = ytPlayer.getCurrentTime();
    const dur = ytPlayer.getDuration();
    if (!dur) return;
    const p = (cur / dur) * 100;
    progressFill.style.width  = p + '%';
    progressHandle.style.left = p + '%';
    currentTimeEl.textContent = formatTime(cur);
  }

  function togglePlay() {
    if (!ytReady) return;
    ytPlayer.getPlayerState() === YT.PlayerState.PLAYING
      ? ytPlayer.pauseVideo()
      : ytPlayer.playVideo();
  }

  playBtn.addEventListener('click', togglePlay);

  // Click on video area (not controls) also toggles play
  document.getElementById('ytWrapper').addEventListener('click', function (e) {
    if (e.target.closest('#videoControls')) return;
    togglePlay();
  });

  progressWrapper.addEventListener('click', e => {
    if (!ytReady) return;
    const r = progressBar.getBoundingClientRect();
    ytPlayer.seekTo(((e.clientX - r.left) / r.width) * ytPlayer.getDuration(), true);
  });

  volumeBtn.addEventListener('click', () => {
    if (!ytReady) return;
    if (ytPlayer.isMuted()) { ytPlayer.unMute(); volumeBtn.innerHTML = svgVolOn; }
    else                    { ytPlayer.mute();   volumeBtn.innerHTML = svgVolOff; }
  });

  volumeSlider.addEventListener('input', e => {
    if (!ytReady) return;
    ytPlayer.setVolume(parseInt(e.target.value));
    ytPlayer.unMute();
    volumeBtn.innerHTML = svgVolOn;
  });

  document.getElementById('fullscreenBtn').addEventListener('click', () => {
    const wrap = document.getElementById('ytWrapper');
    document.fullscreenElement ? document.exitFullscreen() : wrap.requestFullscreen?.();
  });

  function seekWithOptionalSegment(start, end) {
    if (!ytReady) return;
    ytPlayer.seekTo(Math.max(0, start - 1), true);
    ytPlayer.playVideo();
    clearTimeout(window._ytStopTimeout);
    if (!isNaN(end) && end > start) {
      window._ytStopTimeout = setTimeout(() => ytPlayer.pauseVideo(), (end - start + 1) * 1000);
    }
  }

  const bookmarkEvents = @json($match->events->map(fn($e) => ['time' => $e->time_start, 'corner' => $e->fighter?->corner]));

  function renderBookmarks() {
    if (!ytReady) return;
    const dur = ytPlayer.getDuration();
    if (!dur) return;
    const container = document.getElementById('bookmarkMarkers');
    container.innerHTML = '';
    bookmarkEvents.forEach(ev => {
      const m = document.createElement('div');
      m.className = 'bookmark-marker ' + (ev.corner ?? 'yellow');
      m.style.left = ((ev.time / dur) * 100) + '%';
      container.appendChild(m);
    });
  }
</script>
@else
{{-- ================================================================
     Native <video> controls
     ================================================================ --}}
<script>
  const IS_YOUTUBE = false;
  const video      = document.getElementById('sportsVideo');
  const playBtn    = document.getElementById('playBtn');

  function togglePlay() { video.paused ? video.play() : video.pause(); }
  playBtn.addEventListener('click', togglePlay);
  video.addEventListener('click', togglePlay);
  video.addEventListener('play',  () => { playBtn.innerHTML = '<svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><rect x="6" y="4" width="4" height="16"></rect><rect x="14" y="4" width="4" height="16"></rect></svg>'; });
  video.addEventListener('pause', () => { playBtn.innerHTML = '<svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><polygon points="5 3 19 12 5 21 5 3"></polygon></svg>'; });

  const progressBar     = document.getElementById('progressBar');
  const progressWrapper = document.getElementById('progressWrapper');
  const progressFill    = document.getElementById('progressFill');
  const progressHandle  = document.getElementById('progressHandle');
  const currentTimeEl   = document.getElementById('currentTime');
  const durationEl      = document.getElementById('duration');

  video.addEventListener('timeupdate', () => {
    if (!video.duration) return;
    const p = (video.currentTime / video.duration) * 100;
    progressFill.style.width  = p + '%';
    progressHandle.style.left = p + '%';
    currentTimeEl.textContent = formatTime(video.currentTime);
  });
  video.addEventListener('loadedmetadata', () => { durationEl.textContent = formatTime(video.duration); renderBookmarks(); });
  video.addEventListener('loadeddata', renderBookmarks);
  progressWrapper.addEventListener('click', e => {
    const r = progressBar.getBoundingClientRect();
    video.currentTime = ((e.clientX - r.left) / r.width) * video.duration;
  });

  const volumeBtn    = document.getElementById('volumeBtn');
  const volumeSlider = document.getElementById('volumeSlider');
  const svgVolumeOn  = '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"></polygon><path d="M19.07 4.93a10 10 0 0 1 0 14.14M15.54 8.46a5 5 0 0 1 0 7.07"></path></svg>';
  const svgVolumeOff = '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"></polygon><line x1="23" y1="9" x2="17" y2="15"></line><line x1="17" y1="9" x2="23" y2="15"></line></svg>';
  video.volume = 1;
  volumeBtn.addEventListener('click', () => { video.muted = !video.muted; volumeBtn.innerHTML = video.muted ? svgVolumeOff : svgVolumeOn; });
  volumeSlider.addEventListener('input', e => { video.volume = e.target.value / 100; video.muted = false; volumeBtn.innerHTML = svgVolumeOn; });

  document.getElementById('fullscreenBtn').addEventListener('click', () => {
    const wrap = document.querySelector('.video-wrapper');
    document.fullscreenElement ? document.exitFullscreen() : wrap.requestFullscreen?.();
  });

  function seekWithOptionalSegment(start, end) {
    video.currentTime = Math.max(0, start - 1);
    video.play();
    if (!isNaN(end) && end > start) {
      const h = () => { if (video.currentTime >= end) { video.pause(); video.removeEventListener('timeupdate', h); } };
      video.addEventListener('timeupdate', h);
    }
  }
</script>
@endif

{{-- Shared utilities (sidebar, tabs, modals, description) handled by video.js --}}
<script>
  // ---- Save ----
  document.getElementById('saveBtn')?.addEventListener('click', function () { this.classList.toggle('saved'); });

  // ---- Like / Dislike (persist via fetch + localStorage) ----
  (function () {
    const matchId    = {{ $match->id }};
    const LS_LIKE    = 'match_' + matchId + '_liked';
    const LS_DISLIKE = 'match_' + matchId + '_disliked';
    const csrfToken  = document.querySelector('meta[name="csrf-token"]').content;

    const likeBtn    = document.getElementById('likeBtn');
    const dislikeBtn = document.getElementById('dislikeBtn');

    if (localStorage.getItem(LS_LIKE))    likeBtn?.classList.add('liked');
    if (localStorage.getItem(LS_DISLIKE)) dislikeBtn?.classList.add('disliked');

    likeBtn?.addEventListener('click', function () {
      if (localStorage.getItem(LS_LIKE)) return;
      fetch('{{ route("matches.like", $match) }}', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': csrfToken },
      })
      .then(r => r.json())
      .then(data => {
        likeBtn.classList.add('liked');
        likeBtn.querySelector('span').textContent = Number(data.likes_count).toLocaleString();
        localStorage.setItem(LS_LIKE, '1');
      });
    });

    dislikeBtn?.addEventListener('click', function () {
      if (localStorage.getItem(LS_DISLIKE)) return;
      fetch('{{ route("matches.dislike", $match) }}', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': csrfToken },
      })
      .then(r => r.json())
      .then(data => {
        dislikeBtn.classList.add('disliked');
        dislikeBtn.querySelector('span').textContent = Number(data.dislikes_count).toLocaleString();
        localStorage.setItem(LS_DISLIKE, '1');
      });
    });
  })();

  // ---- Reply toggle ----
  (function () {
    let openReplyForm = null;

    document.querySelectorAll('.reply-toggle-btn').forEach(btn => {
      btn.addEventListener('click', function () {
        const form = document.getElementById(this.dataset.replyTarget);
        if (!form) return;
        if (openReplyForm && openReplyForm !== form) openReplyForm.style.display = 'none';
        const isOpen = form.style.display !== 'none';
        form.style.display = isOpen ? 'none' : '';
        openReplyForm = isOpen ? null : form;
        if (!isOpen) form.querySelector('input[name="author_name"]')?.focus();
      });
    });

    document.querySelectorAll('.reply-cancel-btn').forEach(btn => {
      btn.addEventListener('click', function () {
        const form = document.getElementById(this.dataset.replyTarget);
        if (form) form.style.display = 'none';
        openReplyForm = null;
      });
    });
  })();
</script>
@endpush
