@extends('layouts.app')

@section('title', 'RAD Best Coffee | Specialty Ethiopian Coffee Export')
@section('description', 'RAD Best Coffee connects global buyers with specialty Ethiopian coffees from Yirgacheffe, Guji and Sidama, with structured quality assurance and reliable export services.')
@section('body_class', 'page-coffee')

@push('styles')
    @vite('resources/css/pages/coffee.css')
@endpush

@push('scripts')
    @vite('resources/js/pages/coffee.js')
@endpush

@section('content')

<x-page-hero image="assets/img/coffee-cherries-field.jpg" position="center 55%" :crumbs="[['label' => 'Divisions', 'url' => route('home').'#divisions'], ['label' => 'Coffee']]" eyebrow="RAD Best Coffee">
  <x-slot:title>Ethiopia's Finest Origins, <span class="serif">to Global Markets.</span></x-slot:title>
  We connect international buyers with specialty coffees from some of Ethiopia's most respected growing regions, combining origin expertise with rigorous quality management and dependable export services.
  <x-slot:ctas>
      <a href="#origins" class="btn btn-sky">Explore our origins <span class="arr">→</span></a>
      <a href="#enquire" class="btn btn-ghost">Export enquiries</a>
  </x-slot:ctas>
  <x-slot:stats>
      <div><b>3</b><small>Renowned origins</small></div>
      <div><b>2,400 m</b><small>Highest-altitude lots (Guji)</small></div>
      <div><b>4+</b><small>Processing methods</small></div>
      <div><b>Heirloom</b><small>Indigenous Ethiopian varieties</small></div>
  </x-slot:stats>
</x-page-hero>

<!-- INTRO -->
<section id="about-coffee">
  <div class="wrap about-grid">
    <div class="about-media triad rv">
      <div class="tile">
        <img src="{{ asset('assets/img/t/coffee-women-beds.jpg') }}" alt="Women hand-sorting natural coffee cherries on raised drying beds" width="600" height="800" loading="lazy">
        <span class="pill">Raised Drying Beds</span>
      </div>
      <div class="tile">
        <img src="{{ asset('assets/img/t/coffee-green-hands.jpg') }}" alt="Washed green coffee beans held in two hands" width="600" height="800" loading="lazy">
        <span class="pill">Washed Green Lots</span>
      </div>
      <div class="tile">
        <img src="{{ asset('assets/img/t/coffee-tasting.jpg') }}" alt="Specialty coffee cupping and quality assessment" width="800" height="533" loading="lazy">
        <span class="pill">Quality Cupping</span>
      </div>
    </div>
    <div class="prose">
      <span class="eyebrow rv">Bringing Ethiopia's finest coffee origins to global markets</span>
      <h2 class="rv d1">More Than Export. <span class="serif">Traceable, Carefully Selected.</span></h2>
      <p class="lead rv d2">Coffee is one of Ethiopia's most significant agricultural exports and a defining part of the country's heritage. At RAD Best Coffee, we connect international buyers with specialty coffees sourced from some of Ethiopia's most respected coffee-growing regions.</p>
      <p class="rv d2">Our portfolio reflects the diversity of Ethiopian coffee. We source from renowned origins including Yirgacheffe, Guji and Sidama, each offering distinctive flavor profiles shaped by unique altitudes, climates and generations of coffee-growing knowledge. Through close collaboration with trusted suppliers and washing stations, we ensure every lot meets the standards expected by specialty buyers worldwide.</p>
      <ul class="ticks rv d3">
        <li>Specialty-grade lots from Yirgacheffe, Guji and Sidama</li>
        <li>Washed, natural, anaerobic and red honey processing</li>
        <li>Traceable lots with structured quality assurance</li>
        <li>Export documentation and logistics handled end to end</li>
      </ul>
    </div>
  </div>
</section>

<!-- QUOTE BAND -->
<section class="promise">
  <div class="wrap">
    <div class="journey-band rv">
      <img src="{{ asset('assets/img/coffee-smelling.jpg') }}" alt="Coffee farmer checking the aroma of drying coffee on a raised bed" width="1800" height="1296" loading="lazy">
      <div class="tx on-dark">
        <span class="eyebrow">Our promise</span>
        <h3>"We do more than export coffee."</h3>
        <p>We deliver traceable, carefully selected coffees that represent the quality, diversity, and heritage of Ethiopian specialty coffee.</p>
      </div>
    </div>
  </div>
</section>

<!-- ORIGINS -->
<section class="alt" id="origins">
  <div class="wrap">
    <div class="journey-head">
      <div>
        <span class="eyebrow rv">Ethiopia's distinguished coffee origins</span>
        <h2 class="rv d1">Three Origins, <span class="serif">Three Cup Profiles.</span></h2>
      </div>
      <p class="lead rv d2">Each origin carries its own altitude, rainfall, heirloom varieties and community of growers. Choose an origin to see its profile, lots and cupping notes.</p>
    </div>

    {{-- Origins are data-driven: config/coffee.php. Selector cards + panels are switched by
         resources/js/pages/coffee.js (deep links like /coffee#guji); styles: coffee.css → .og-* --}}
    @php [$altMin, $altMax] = $altitudeScale; $altSpan = $altMax - $altMin; @endphp
    <div data-tabs class="og">
      <div class="og-tabs rv" role="tablist" aria-label="Coffee origins">
        @foreach ($origins as $n => $o)
        <button class="og-tab" type="button" role="tab" id="tab-{{ $o['id'] }}" data-t="{{ $o['id'] }}" aria-controls="{{ $o['id'] }}" aria-selected="{{ $n === 0 ? 'true' : 'false' }}">
          <span class="og-tab-no">{{ sprintf('%02d', $n + 1) }}</span>
          <b>{{ $o['tab'] }}</b>
          <small>{{ $o['hint'] }}</small>
          @if ($o['altitude'])
          <span class="og-alt" aria-label="Altitude {{ number_format($o['altitude'][0]) }} to {{ number_format($o['altitude'][1]) }} metres">
            <i style="--a:{{ round(($o['altitude'][0] - $altMin) / $altSpan * 100, 2) }}%;--b:{{ round(($o['altitude'][1] - $o['altitude'][0]) / $altSpan * 100, 2) }}%"></i>
            <em>{{ number_format($o['altitude'][0]) }}–{{ number_format($o['altitude'][1]) }} m</em>
          </span>
          @else
          <span class="og-alt og-alt-none"><em>Washed → Mosto</em></span>
          @endif
        </button>
        @endforeach
      </div>

      @foreach ($origins as $n => $o)
      <div class="panel og-panel @if($n === 0) on @endif" id="{{ $o['id'] }}" role="tabpanel" aria-labelledby="tab-{{ $o['id'] }}">

        {{-- cinematic banner + key facts --}}
        <div class="og-hero">
          <img src="{{ asset('assets/img/' . $o['image']['file']) }}" alt="{{ $o['image']['alt'] }}" loading="lazy">
          <div class="og-hero-tx on-dark">
            <span class="og-kicker">Origin {{ sprintf('%02d', $n + 1) }}</span>
            <h3>{{ $o['title'] }}</h3>
            <p>{{ $o['tagline'] }}</p>
          </div>
          <dl class="og-facts">
            @foreach ($o['facts'] as $label => $value)
            <div><dt>{{ $label }}</dt><dd>{{ $value }}</dd></div>
            @endforeach
          </dl>
        </div>

        {{-- story + cup profile --}}
        <div class="og-body">
          <div class="og-story">
            @foreach ($o['story'] as $para)
              @if (is_array($para))
              <p><b>{{ $para[0] }}</b> {{ $para[1] }}</p>
              @else
              <p>{{ $para }}</p>
              @endif
            @endforeach
            @if ($o['communities'])
            <div class="og-comm">
              <span>Communities we source from</span>
              <ul>@foreach ($o['communities'] as $c)<li>{{ $c }}</li>@endforeach</ul>
            </div>
            @endif
          </div>

          @if ($o['cup'])
          <aside class="og-cup">
            <span class="og-cup-label">Cup profile</span>
            <ul class="og-notes">@foreach ($o['notes'] as $note)<li>{{ $note }}</li>@endforeach</ul>
            <p>{{ $o['cup'] }}</p>
          </aside>
          @elseif (! empty($o['processes']))
          <aside class="og-cup og-proc">
            <span class="og-cup-label">Processing methods</span>
            <ol>@foreach ($o['processes'] as $i => [$method, $kind])<li><em>{{ sprintf('%02d', $i + 1) }}</em><b>{{ $method }}</b><small>{{ $kind }}</small></li>@endforeach</ol>
          </aside>
          @endif
        </div>

        {{-- featured lots --}}
        @if ($o['lots'])
        <div class="og-lots-head"><span>{{ count($o['lots']) > 1 ? 'Featured lots' : 'Featured lot' }}</span><i></i><em>{{ count($o['lots']) }}</em></div>
        <div class="og-lots @if(count($o['lots']) === 1) single @endif">
          @foreach ($o['lots'] as $lot)
          <article class="og-lot">
            <span class="tagline">{{ $lot['tagline'] }}</span>
            <h4>{{ $lot['name'] }}</h4>
            @if ($lot['text'])<p>{{ $lot['text'] }}</p>@endif
            <dl class="spec">
              @foreach ($lot['spec'] as $row)
              <div @if(! empty($row['full'])) class="full" @endif><dt>{{ $row[0] }}</dt><dd>{{ $row[1] }}</dd></div>
              @endforeach
            </dl>
          </article>
          @endforeach
        </div>
        @endif
      </div>
      @endforeach
    </div>
  </div>
</section>

<!-- QUALITY COMMITMENT -->
<section class="divisions on-dark" id="quality">
  <div class="wrap">
    <div class="div-head">
      <div>
        <span class="eyebrow rv">The RAD Best quality commitment</span>
        <h2 class="rv d1">Quality at <span class="serif">Every Stage.</span></h2>
      </div>
      <p class="lead rv d2">Quality is central to every stage of our export process. From origin selection through final shipment, every coffee lot undergoes a structured quality assurance process designed to ensure consistency, traceability and compliance with international export requirements.</p>
    </div>
    <div class="points">
      <div class="point rv"><div class="ic">01</div><h3>Careful Sourcing</h3><p>From trusted farmers, cooperatives and washing stations.</p></div>
      <div class="point rv d1"><div class="ic">02</div><h3>Grading &amp; Moisture</h3><p>Physical grading and moisture content inspection on every lot.</p></div>
      <div class="point rv d2"><div class="ic">03</div><h3>Defect Analysis</h3><p>Defect analysis and quality screening before a lot is approved.</p></div>
      <div class="point rv"><div class="ic">04</div><h3>Cupping &amp; Sensory Evaluation</h3><p>Professional cupping and sensory evaluation of each coffee.</p></div>
      <div class="point rv d1"><div class="ic">05</div><h3>Regulatory Compliance</h3><p>Compliance with Ethiopian export regulations and international quality standards.</p></div>
      <div class="point rv d2"><div class="ic">06</div><h3>Export Logistics</h3><p>Efficient export documentation and logistics coordination.</p></div>
    </div>
  </div>
</section>

<!-- CHERRY TO CUP -->
<section id="journey">
  <div class="wrap">
    <div class="journey-head">
      <div>
        <span class="eyebrow rv">From cherry to cup</span>
        <h2 class="rv d1">Every Bean, <span class="serif">Touched by Hand.</span></h2>
      </div>
      <p class="lead rv d2">At altitude, coffee trees flourish in a cool climate and produce prized beans. Here is how a cherry becomes an export-grade green bean.</p>
    </div>
    <div class="steps">
      <div class="step rv"><div class="ph"><img src="{{ asset('assets/img/t/coffee-cherries-hands.jpg') }}" alt="Freshly picked coffee cherries" width="600" height="800" loading="lazy"></div><div class="tx"><h3>Selective Harvest</h3><p>Farmers handpick only ripe cherries, so each one captures the land's essence.</p></div></div>
      <div class="step rv d1"><div class="ph"><img src="{{ asset('assets/img/t/coffee-women-beds.jpg') }}" alt="Women sorting cherries on raised beds" width="600" height="800" loading="lazy"></div><div class="tx"><h3>Sorting &amp; Grading</h3><p>Cherries are sorted by hand for ripeness and density before drying.</p></div></div>
      <div class="step rv d2"><div class="ph"><img src="{{ asset('assets/img/t/coffee-washed-beans.jpg') }}" alt="Washed parchment coffee on a drying bed" width="600" height="800" loading="lazy"></div><div class="tx"><h3>Washing &amp; Drying</h3><p>Meticulous washing, then slow drying on raised beds, turned by hand.</p></div></div>
      <div class="step rv d3"><div class="ph"><img src="{{ asset('assets/img/t/coffee-green-hands.jpg') }}" alt="Green coffee beans in hands" width="600" height="800" loading="lazy"></div><div class="tx"><h3>Cupping &amp; Export</h3><p>Graded, cupped and packed for export to specialty buyers worldwide.</p></div></div>
    </div>
  </div>
</section>

<!-- PHOTO MOSAIC -->
<section class="alt tight">
  <div class="wrap">
    <div class="gal-head">
      <div><span class="eyebrow rv">At origin</span><h2 class="rv d1">Faces and Places <span class="serif">Behind the Lots.</span></h2></div>
      <a href="{{ route('gallery') }}#coffee" class="btn btn-navy rv d2">More coffee photos <span class="arr">→</span></a>
    </div>
    <div class="mosaic" data-lightbox>
      <figure class="w2 h2 rv"><img src="{{ asset('assets/img/t/coffee-team-workers.jpg') }}" alt="Team and workers on the drying beds" width="800" height="450" data-full="{{ asset('assets/img/coffee-team-workers.jpg') }}" loading="lazy"><figcaption>Team and workers on the beds</figcaption></figure>
      <figure class="rv d1"><img src="{{ asset('assets/img/t/coffee-cherries-close.jpg') }}" alt="Selecting cherries" width="600" height="800" data-full="{{ asset('assets/img/coffee-cherries-close.jpg') }}" loading="lazy"><figcaption>Selecting ripe cherries</figcaption></figure>
      <figure class="rv d2"><img src="{{ asset('assets/img/t/coffee-green-hands.jpg') }}" alt="Green beans" width="600" height="800" data-full="{{ asset('assets/img/coffee-green-hands.jpg') }}" loading="lazy"><figcaption>Washed green beans</figcaption></figure>
      <figure class="w2 rv d1"><img src="{{ asset('assets/img/t/coffee-tasting.jpg') }}" alt="Quality checks at origin" width="800" height="351" data-full="{{ asset('assets/img/coffee-tasting.jpg') }}" loading="lazy"><figcaption>Aroma checks at the beds</figcaption></figure>
    </div>
  </div>
</section>

<x-cta-band id="enquire" image="assets/img/coffee-tasting.jpg" width="1800" height="789" phone="+251911216682" phone-label="+251 91 121 6682">
  <x-slot:title>Ready to Elevate Your Coffee Offerings and Build a Strong <span class="serif">Export Partnership?</span></x-slot:title>
  RAD Best Coffee is your direct gateway to Ethiopian specialty coffee, sourced with integrity and exported with precision.
  <x-slot:checks><span>Export enquiries: <a class="mail" href="mailto:Export@radbesttrading.com">Export@radbesttrading.com</a></span><span><a class="mail" href="mailto:info@radbesttrading.com">info@radbesttrading.com</a></span><span>+251 911 216 682 · +251 911 212 609 · +251 903 444 440 · +251 939 611 111</span></x-slot:checks>
</x-cta-band>

@endsection
