<section class="match-card">
  <div class="match-header">
    <div class="match-label">{{ $match->division }}</div>
  </div>

  <div class="fighters-row">
    {{-- Blue fighter --}}
    <article class="fighter-card">
      <div class="fighter-top">
        @if($blue && $blue->photo)
        <div class="fighter-photo">
          <img src="{{ $blue->photo }}" alt="{{ $blue->name }}" />
        </div>
        @endif
        <div class="fighter-logo-stack">
          @if($blue && $blue->club_logo)
          <div class="fighter-logo"><img src="{{ $blue->club_logo }}" alt="{{ $blue->team }} logo" /></div>
          @endif
          <span class="fighter-badge blue">Blue</span>
        </div>
      </div>
      @if($blue)
      <div class="fighter-info">
        <div class="fighter-name blue-corner">{{ $blue->name }}</div>
        <div class="fighter-team">{{ $blue->team }}</div>
        <div class="fighter-country">
          <span>{{ $blue->country_flag }}</span>
          <span>{{ $blue->country }}</span>
        </div>
      </div>
      @endif
    </article>

    {{-- Center / Score --}}
    <div class="match-center">
      <div class="score-pill">
        <span class="score-number">{{ $match->blue_score }}</span>
        <span class="score-label">Final score</span>
        <span class="score-number">{{ $match->red_score }}</span>
      </div>
      @if($match->center_referee)
      <div class="referee-block">
        <div class="text-gold">{{ $match->center_referee }}</div>
        <div class="ref-label">Center Referee</div>
      </div>
      @endif
    </div>

    {{-- Red fighter --}}
    <article class="fighter-card">
      <div class="fighter-top">
        <div class="fighter-logo-stack">
          @if($red && $red->club_logo)
          <div class="fighter-logo"><img src="{{ $red->club_logo }}" alt="{{ $red->team }} logo" /></div>
          @endif
          <span class="fighter-badge red">Red</span>
        </div>
        @if($red && $red->photo)
        <div class="fighter-photo">
          <img src="{{ $red->photo }}" alt="{{ $red->name }}" />
        </div>
        @endif
      </div>
      @if($red)
      <div class="fighter-info">
        <div class="fighter-name red-corner">{{ $red->name }}</div>
        <div class="fighter-team">{{ $red->team }}</div>
        <div class="fighter-country">
          <span>{{ $red->country_flag }}</span>
          <span>{{ $red->country }}</span>
        </div>
      </div>
      @endif
    </article>
  </div>

  <div class="match-footer">
    @if($match->venue)
    <a class="hall-link" href="{{ $match->venue_url ?? '#' }}" target="_blank" rel="noopener noreferrer">
      📍 {{ $match->venue }}
    </a>
    @endif
    @if($match->scoring_system)
    • {{ $match->scoring_system }}
    @endif
  </div>
</section>
