@extends('layouts.app')

@section('title', 'RAD Best Business Group')
@section('description', 'RAD Best Business Group: specialty Ethiopian coffee export, textile manufacturing, and workspace & interior solutions. From Ethiopia to the world.')
@section('body_class', 'page-home')

@push('styles')
    @vite('resources/css/pages/home.css')
@endpush

@section('content')

<!-- HERO - 3D luxury sector showcase. Order: Coffee → Manufacturing → Trading (each with its own colour theme).
     Behaviour: resources/js/components/hero-slider.js · Styles: resources/css/pages/home.css -->
<header class="hero hero-lux" id="top" data-theme="coffee" data-hero-slider tabindex="0" aria-roledescription="carousel" aria-label="RAD Best Business Group core sectors">

  <!-- full-bleed backgrounds (crossfade + mouse parallax) -->
  <div class="hl-bgs" aria-hidden="true">
    <div class="hl-bg is-active" data-hero-bg style="background-image:url('{{ asset('assets/img/coffee-team-workers.jpg') }}')"></div>
    <div class="hl-bg" data-hero-bg style="background-image:url('{{ asset('assets/img/mfg-spinning-hall.jpg') }}')"></div>
    <div class="hl-bg" data-hero-bg style="background-image:url('{{ asset('assets/img/trade-executive-suite.jpg') }}')"></div>
  </div>
  <div class="hl-veil" aria-hidden="true"></div>

  <!-- golden "yarn" threads drifting across the hero -->
  <svg class="hl-threads" viewBox="0 0 1440 900" preserveAspectRatio="none" aria-hidden="true">
    <defs>
      <linearGradient id="hlThread" x1="0" x2="1" y1="0" y2="0">
        <stop offset="0" style="stop-color:var(--gold)" stop-opacity="0"/>
        <stop offset=".3" style="stop-color:var(--gold)"/>
        <stop offset=".72" style="stop-color:var(--sky)"/>
        <stop offset="1" style="stop-color:var(--sky)" stop-opacity="0"/>
      </linearGradient>
    </defs>
    <path class="th th-a" pathLength="1000" d="M-60 700 C 260 560, 540 840, 840 650 S 1260 430, 1500 540"/>
    <path class="th th-b" pathLength="1000" d="M-60 770 C 320 650, 620 910, 920 730 S 1320 540, 1500 620"/>
    <path class="th th-c" pathLength="1000" d="M-60 180 C 360 90, 660 360, 980 240 S 1340 110, 1500 190"/>
    <path class="th-pulse p-a" pathLength="1000" d="M-60 700 C 260 560, 540 840, 840 650 S 1260 430, 1500 540"/>
    <path class="th-pulse p-b" pathLength="1000" d="M-60 770 C 320 650, 620 910, 920 730 S 1320 540, 1500 620"/>
    <path class="th-pulse p-c" pathLength="1000" d="M-60 180 C 360 90, 660 360, 980 240 S 1340 110, 1500 190"/>
  </svg>
  <div class="hl-grain" aria-hidden="true"></div>

  <!-- oversized outlined slide number -->
  <div class="hl-ghost" aria-hidden="true">
    <span class="is-active" data-hero-ghost>01</span>
    <span data-hero-ghost>02</span>
    <span data-hero-ghost>03</span>
  </div>

  <div class="wrap hl-grid">

    <!-- ===== copy ===== -->
    <div class="hl-copy on-dark">

      <!-- 01 · Specialty Coffee -->
      <article class="hl-slide is-active" data-slide data-theme="coffee" aria-hidden="false">
        <span class="hl-eyebrow"><em>01</em><i></i>RAD Best Coffee · Addis Ababa</span>
        <h1 class="hl-title" data-split>From Ethiopia, <span class="serif">to the World.</span></h1>
        <p class="hl-lead">Connecting international buyers with premium specialty coffees from Yirgacheffe, Guji and Sidama through responsible sourcing, meticulous cupping and dependable export.</p>
        <ul class="hl-meta">
          <li><b>3</b><span>Highland origins</span></li>
          <li><b>Washed &amp; Natural</b><span>Processes</span></li>
          <li><b>Export grade</b><span>Cupped &amp; graded</span></li>
        </ul>
        <div class="ctas">
          <a href="{{ route('coffee') }}" class="btn btn-sky">Explore RAD Best Coffee <span class="arr">→</span></a>
          <a href="{{ route('about') }}" class="btn btn-ghost">About the group</a>
        </div>
      </article>

      <!-- 02 · Textile Manufacturing -->
      <article class="hl-slide" data-slide data-theme="manufacturing" aria-hidden="true">
        <span class="hl-eyebrow"><em>02</em><i></i>RAD Best Manufacturing · Lege-Tafo</span>
        <h2 class="hl-title" data-split>Precision Production, <span class="serif">Built to Scale.</span></h2>
        <p class="hl-lead">High-quality dyed yarns, jacquard woven elastic tapes and finished apparel manufactured under one roof at our 30,000 m² integrated facility.</p>
        <ul class="hl-meta">
          <li><b>30,000 m²</b><span>Integrated plant</span></li>
          <li><b>300+</b><span>Skilled employees</span></li>
          <li><b>Yarn → Garment</b><span>Under one roof</span></li>
        </ul>
        <div class="ctas">
          <a href="{{ route('manufacturing') }}" class="btn btn-sky">Explore Manufacturing <span class="arr">→</span></a>
          <a href="#divisions" class="btn btn-ghost">Our divisions</a>
        </div>
      </article>

      <!-- 03 · Trading & Interior Solutions -->
      <article class="hl-slide" data-slide data-theme="trading" aria-hidden="true">
        <span class="hl-eyebrow"><em>03</em><i></i>RAD Best Trading · Garad City Mall</span>
        <h2 class="hl-title" data-split>Inspiring Workspaces, <span class="serif">Turnkey Delivery.</span></h2>
        <p class="hl-lead">Modern luxury executive office furniture, architectural glass, FSL LED lighting, window blinds and acoustic carpets with professional installation across Ethiopia.</p>
        <ul class="hl-meta">
          <li><b>Showroom</b><span>Garad City Mall</span></li>
          <li><b>End-to-end</b><span>Plan · deliver · install</span></li>
          <li><b>Nationwide</b><span>Across Ethiopia</span></li>
        </ul>
        <div class="ctas">
          <a href="{{ route('trading') }}" class="btn btn-sky">Explore RAD Best Trading <span class="arr">→</span></a>
          <a href="{{ route('trading') }}#showroom" class="btn btn-ghost">Browse showroom</a>
        </div>
      </article>
    </div>

    <!-- ===== 3D stage (decorative; the tabs below are the accessible controls) ===== -->
    <div class="hl-stage" aria-hidden="true">
      <div class="hl-scene" data-hero-scene>
        <div class="hl-halo"></div>
        <div class="hl-pedestal"><i></i><i></i><i></i></div>

        <figure class="hl-card" data-hero-card data-pos="0">
          <div class="hl-card-in">
            <img src="{{ asset('assets/img/t/coffee-cherries-hands.jpg') }}" alt="" width="600" height="800">
            <span class="hl-sheen"></span>
            <span class="hl-card-no">01</span>
            <figcaption><small>Specialty Coffee</small><b>Yirgacheffe · Guji · Sidama</b></figcaption>
          </div>
          <div class="hl-chip"><b>3 origins</b><span>Export grade</span></div>
        </figure>

        <figure class="hl-card" data-hero-card data-pos="1">
          <div class="hl-card-in">
            <img src="{{ asset('assets/img/t/mfg-yarn-cones.jpg') }}" alt="" width="650" height="800">
            <span class="hl-sheen"></span>
            <span class="hl-card-no">02</span>
            <figcaption><small>Manufacturing</small><b>Dyed yarns to finished garments</b></figcaption>
          </div>
          <div class="hl-chip"><b>30,000 m²</b><span>Lege-Tafo plant</span></div>
        </figure>

        <figure class="hl-card" data-hero-card data-pos="2">
          <div class="hl-card-in">
            <img src="{{ asset('assets/img/t/trade-executive-curved.jpg') }}" alt="" width="800" height="450">
            <span class="hl-sheen"></span>
            <span class="hl-card-no">03</span>
            <figcaption><small>Trading &amp; Interiors</small><b>Executive workspaces, turnkey</b></figcaption>
          </div>
          <div class="hl-chip"><b>End-to-end</b><span>Design to install</span></div>
        </figure>

        <!-- rotating seal -->
        <div class="hl-seal">
          <svg viewBox="0 0 120 120">
            <defs><path id="hlSealPath" d="M60 60 m-46 0 a46 46 0 1 1 92 0 a46 46 0 1 1 -92 0"/></defs>
            <text><textPath href="#hlSealPath" textLength="286" lengthAdjust="spacing">RAD BEST · MADE IN ETHIOPIA · </textPath></text>
          </svg>
          <b>RB</b>
        </div>
      </div>
    </div>
  </div>

  <!-- controls: sector tabs with built-in progress + arrows -->
  <div class="wrap hl-ctrl">
    <div class="hl-tabs" role="tablist" aria-label="Choose a sector">
      <button class="hl-tab is-active" type="button" role="tab" aria-selected="true" data-slide-dot><em>01</em><span>Coffee</span><i class="hl-bar"><i></i></i></button>
      <button class="hl-tab" type="button" role="tab" aria-selected="false" data-slide-dot><em>02</em><span>Manufacturing</span><i class="hl-bar"><i></i></i></button>
      <button class="hl-tab" type="button" role="tab" aria-selected="false" data-slide-dot><em>03</em><span>Trading</span><i class="hl-bar"><i></i></i></button>
    </div>
    <div class="hl-arrows">
      <button class="hl-arrow" type="button" data-slide-prev aria-label="Previous sector"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M19 12H5M11 6l-6 6 6 6"/></svg></button>
      <button class="hl-arrow" type="button" data-slide-next aria-label="Next sector"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M5 12h14M13 6l6 6-6 6"/></svg></button>
    </div>
  </div>

  <div class="scroll-cue">Scroll</div>
</header>

<!-- ABOUT (summary) -->
<!-- Expanding sector panels: the hovered/focused panel widens and reveals its key fact
     (pure CSS, styles in resources/css/pages/home.css → .who-lux) -->
<section id="about" class="who-lux">
  <div class="wrap about-grid">
    <div class="wl-media rv">
      <div class="wl-panels">
        <a class="wl-panel is-open t-coffee" href="{{ route('coffee') }}">
          <img src="{{ asset('assets/img/t/coffee-cherries-hands.jpg') }}" alt="Specialty Ethiopian coffee cherries at origin" width="600" height="800" loading="lazy">
          <span class="wl-num">01</span>
          <span class="wl-vert">Coffee Export</span>
          <span class="wl-body"><small>RAD Best Coffee</small><b>3 origins</b><span>Yirgacheffe · Guji · Sidama</span></span>
        </a>
        <a class="wl-panel t-mfg" href="{{ route('manufacturing') }}">
          <img src="{{ asset('assets/img/t/mfg-facility-overview.jpg') }}" alt="RAD Best Manufacturing 30,000 m² integrated plant in Lege-Tafo" width="800" height="533" loading="lazy">
          <span class="wl-num">02</span>
          <span class="wl-vert">Manufacturing</span>
          <span class="wl-body"><small>RAD Best Manufacturing</small><b>30,000 m²</b><span>Integrated plant · Lege-Tafo</span></span>
        </a>
        <a class="wl-panel t-trd" href="{{ route('trading') }}">
          <img src="{{ asset('assets/img/t/trade-executive-curved.jpg') }}" alt="Modern executive office solutions from RAD Best Trading" width="800" height="450" loading="lazy">
          <span class="wl-num">03</span>
          <span class="wl-vert">Trading &amp; Interiors</span>
          <span class="wl-body"><small>RAD Best Trading</small><b>End-to-end</b><span>Plan · deliver · install</span></span>
        </a>
      </div>
      <div class="wl-seal" aria-hidden="true">
        <svg viewBox="0 0 120 120">
          <defs><path id="wlSealPath" d="M60 60 m-47 0 a47 47 0 1 1 94 0 a47 47 0 1 1 -94 0"/></defs>
          <text><textPath href="#wlSealPath" textLength="292" lengthAdjust="spacing">CORE SECTORS · ONE STANDARD · </textPath></text>
        </svg>
        <b>3</b>
      </div>
    </div>
    <div>
      <span class="eyebrow rv">Who we are</span>
      <h2 class="rv d1">One Group. Three Industries. <span class="serif">One Standard.</span></h2>
      <div class="pillars">
        <div class="pillar rv d2">
          <div class="ic"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2l3 6.5 7 .9-5.1 4.8 1.3 6.9L12 17.8 5.8 21l1.3-6.9L2 9.4l7-.9z"/></svg></div>
          <div><h3>Quality &amp; Excellence</h3><p>Quality assurance is embedded across sourcing, production, manufacturing and distribution, so every product reflects consistency and reliability.</p></div>
        </div>
        <div class="pillar rv d3">
          <div class="ic"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18h6M10 22h4M12 2a7 7 0 0 0-4 12.7V17h8v-2.3A7 7 0 0 0 12 2z"/></svg></div>
          <div><h3>Innovation &amp; Efficiency</h3><p>Modern technology, skilled expertise and efficient processes that keep improving how we operate and respond to markets.</p></div>
        </div>
        <div class="pillar rv d4">
          <div class="ic"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M8 12l3 3 5-6"/><circle cx="12" cy="12" r="10"/></svg></div>
          <div><h3>Trusted Partnerships</h3><p>Long-term relationships with customers, suppliers, producers and partners, built on transparency, responsiveness and accountability.</p></div>
        </div>
      </div>
      <a href="{{ route('about') }}" class="link-more rv d4">Read our full story <span class="arr">→</span></a>
    </div>
  </div>
</section>

<!-- DIVISIONS -->
<section class="divisions on-dark" id="divisions">
  <div class="wrap">
    <div class="div-head">
      <div>
        <span class="eyebrow rv">One standard across three sectors</span>
        <h2 class="rv d1">Excellence at Scale, <span class="serif">Across Every Division.</span></h2>
      </div>
      <p class="lead rv d2">From highland specialty coffee washing stations to our 30,000 m² textile plant and modern corporate showroom, RAD Best Business Group delivers dependable quality at every stage.</p>
    </div>
    <div class="div-grid">
      <article class="card coffee rv">
        <span class="num">01</span>
        <span class="tag">RAD Best Coffee</span>
        <h3>Export of Specialty Ethiopian Coffee</h3>
        <p>Connecting global buyers with premium Ethiopian specialty coffees through responsible sourcing, quality assurance and dependable export services.</p>
        <ul><li>Yirgacheffe</li><li>Guji</li><li>Sidama</li><li>Washed &amp; natural</li></ul>
        <div class="stat"><b>3</b><span>highland origins · export grade</span></div>
        <a href="{{ route('coffee') }}" class="more">Explore Coffee <span class="arr">→</span></a>
      </article>
      <article class="card mfg rv d1">
        <span class="num">02</span>
        <span class="tag">RAD Best Manufacturing</span>
        <h3>Dyed Yarns, Fabrics &amp; Garments</h3>
        <p>High-quality dyed yarns, jacquard woven elastic tapes and finished apparel from our 30,000 m² integrated facility in Lege-Tafo.</p>
        <ul><li>Dyed yarns</li><li>Elastic tapes</li><li>Fabrics</li><li>Finished garments</li></ul>
        <div class="stat"><b>300+</b><span>employees · yarn to garment</span></div>
        <a href="{{ route('manufacturing') }}" class="more">Explore Manufacturing <span class="arr">→</span></a>
      </article>
      <article class="card trd rv d2">
        <span class="num">03</span>
        <span class="tag">RAD Best Trading</span>
        <h3>Workspace &amp; Interior Solutions</h3>
        <p>Modern executive office furniture, architectural glass, FSL LED lighting, window blinds, carpets and façade installation.</p>
        <ul><li>Executive suites</li><li>FSL lighting</li><li>Acoustic carpets</li><li>Glass partitions</li></ul>
        <div class="stat"><b>End-to-end</b><span>planning, delivery &amp; installation</span></div>
        <a href="{{ route('trading') }}" class="more">Explore Trading <span class="arr">→</span></a>
      </article>
    </div>
  </div>
</section>

<!-- GROUP CAPABILITY -->
<section id="journey">
  <div class="wrap">
    {{-- Cinematic band: three photos crossfade on an 18s CSS loop; the sector labels
         and dots run on the same loop. Styles: home.css → .gc-band --}}
    <div class="gc-band rv">
      <div class="gc-bgs" aria-hidden="true">
        <img src="{{ asset('assets/img/coffee-beds-wide.jpg') }}" alt="" loading="lazy">
        <img src="{{ asset('assets/img/mfg-facility-overview.jpg') }}" alt="" width="1600" height="1067" loading="lazy">
        <img src="{{ asset('assets/img/trade-conference-boardroom.jpg') }}" alt="" loading="lazy">
      </div>

      <div class="gc-panel on-dark">
        <span class="eyebrow">Group capability</span>
        <h3>Built on <em>Quality</em>, <em>Reliability</em> and Lasting <em>Partnerships</em>.</h3>
        <p>Whether exporting specialty coffee to international roasters, manufacturing textiles for local and export markets, or fitting out corporate headquarters, we hold every deliverable to the same uncompromising standard.</p>
        <a href="{{ route('about') }}" class="link-more">Read our full group story <span class="arr">→</span></a>
      </div>

      <ul class="gc-chips">
        <li><i aria-hidden="true">◆</i><b>3 origins</b><span>Yirgacheffe · Guji · Sidama</span></li>
        <li><i aria-hidden="true">◆</i><b>30,000 m²</b><span>Integrated textile plant</span></li>
        <li><i aria-hidden="true">◆</i><b>Turnkey</b><span>Workspace delivery &amp; installation</span></li>
      </ul>

      <div class="gc-now" aria-hidden="true">
        <span class="gc-labels"><span>Coffee · Highland origins</span><span>Manufacturing · Lege-Tafo</span><span>Trading · Garad City Mall</span></span>
        <span class="gc-dots"><i></i><i></i><i></i></span>
      </div>
    </div>
  </div>
</section>

<!-- FACTS -->
<section class="people">
  <div class="wrap">
    <div class="facts">
      <div class="fact rv d2"><b>On the ground</b><span>Our team works side by side with producers at the washing stations.</span></div>
      <div class="fact rv d3"><b>Trusted suppliers</b><span>Long-term work with growers, mills and verified manufacturers.</span></div>
      <div class="fact rv d3"><b>Local employment</b><span>300+ jobs across our factory floor, offices and supply chain.</span></div>
      <div class="fact rv d4"><b>Made in Ethiopia</b><span>Bringing Ethiopian products and capability to the world.</span></div>
    </div>
  </div>
</section>

<!-- NUMBERS -->
<div class="numbers">
  <div class="wrap num-grid">
    <div class="rv"><b><span class="count" data-to="300">0</span><i>+</i></b><span>Employees across coffee, trading and manufacturing</span></div>
    <div class="rv d1"><b><span class="count" data-to="3">0</span></b><span>Core business divisions under one group</span></div>
    <div class="rv d3"><b><span class="count" data-to="30000">0</span><i> m²</i></b><span>Integrated textile facility &amp; corporate showrooms</span></div>
  </div>
</div>

<!-- GALLERY PREVIEW (2 Coffee · 2 Manufacturing · 2 Trading) -->
<section id="gallery">
  <div class="wrap">
    <div class="gal-head">
      <div>
        <span class="eyebrow rv">Gallery</span>
        <h2 class="rv d1">Moments <span class="serif">Across the Group.</span></h2>
      </div>
      <p class="lead rv d2">From the drying beds of Ethiopia's highlands to our factory floor and showroom. Click any image to view it full size.</p>
    </div>
    <div class="gallery" data-lightbox>
      <figure class="g1 rv"><img src="{{ asset('assets/img/t/mfg-facility-overview.jpg') }}" alt="Elevated view of the Lege-Tafo textile manufacturing facility" width="800" height="533" data-full="{{ asset('assets/img/mfg-facility-overview.jpg') }}" loading="lazy"><figcaption>Lege-Tafo manufacturing facility</figcaption></figure>
      <figure class="g2 rv d1"><img src="{{ asset('assets/img/t/coffee-cherries-field.jpg') }}" alt="Ripe coffee cherries on a drying bed" width="800" height="450" data-full="{{ asset('assets/img/coffee-cherries-field.jpg') }}" loading="lazy"><figcaption>Highland coffee harvest</figcaption></figure>
      <figure class="g3 rv d2"><img src="{{ asset('assets/img/t/trade-executive-suite.jpg') }}" alt="Executive office suite in Garad Mall showroom" width="800" height="452" data-full="{{ asset('assets/img/trade-executive-suite.jpg') }}" loading="lazy"><figcaption>Executive office suite</figcaption></figure>
      <figure class="g4 rv"><img src="{{ asset('assets/img/t/coffee-women-beds.jpg') }}" alt="Women sorting natural coffee" width="600" height="800" data-full="{{ asset('assets/img/coffee-women-beds.jpg') }}" loading="lazy"><figcaption>Hand-sorting naturals</figcaption></figure>
      <figure class="g5 rv d1"><img src="{{ asset('assets/img/t/mfg-finished-tapes.jpg') }}" alt="Finished coils of jacquard elastic tapes" width="800" height="533" data-full="{{ asset('assets/img/mfg-finished-tapes.jpg') }}" loading="lazy"><figcaption>Finished elastic &amp; tapes</figcaption></figure>
      <figure class="g6 rv d2"><img src="{{ asset('assets/img/t/trade-lounge-swivel.jpg') }}" alt="Reception lounge armchairs in modern workspace" width="800" height="450" data-full="{{ asset('assets/img/trade-lounge-swivel.jpg') }}" loading="lazy"><figcaption>Reception lounge seating</figcaption></figure>
    </div>
    <div class="center rv"><a href="{{ route('gallery') }}" class="btn btn-navy">View the full gallery <span class="arr">→</span></a></div>
  </div>
</section>

<!-- TESTIMONIALS -->
<section class="testi">
  <div class="wrap">
    <div class="center">
      <span class="eyebrow rv">What partners say</span>
      <h2 class="rv d1">Trusted by Industry <span class="serif">Leaders.</span></h2>
    </div>
    <x-testimonial-slider :items="['royal-coffee', 'amaga', 'eeig']" />
    <x-client-marquee />
  </div>
</section>

@endsection
