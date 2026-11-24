@extends('layouts.app')

@section('title', 'RAD Best Business Group')
@section('description', 'RAD Best Business Group — specialty Ethiopian coffee export, textile manufacturing, and workspace & interior solutions. From Ethiopia to the world.')
@section('body_class', 'page-home')

@push('styles')
    @vite('resources/css/pages/home.css')
@endpush

@section('content')

<!-- HERO SLIDER (Romina-style 3-sector crossfade) -->
<header class="hero hero-slider" id="top" data-hero-slider tabindex="0" aria-label="RAD Best Business Group Core Sectors">

  <!-- Slide 1: Specialty Coffee -->
  <div class="hero-slide active" data-slide="0" aria-hidden="false">
    <div class="bg" style="background-image:url('{{ asset('assets/img/coffee-team-workers.jpg') }}')"></div>
    <div class="wrap on-dark">
      <div class="slide-content">
        <span class="eyebrow rv">RAD Best Coffee · Addis Ababa</span>
        <h1 class="rv d1">From Ethiopia, <span class="serif">to the World.</span></h1>
        <p class="rv d2">Connecting international buyers with premium specialty coffees from Yirgacheffe, Guji and Sidama through responsible sourcing, meticulous cupping and dependable export.</p>
        <div class="ctas rv d3">
          <a href="{{ route('coffee') }}" class="btn btn-sky">Explore RAD Best Coffee <span class="arr">→</span></a>
          <a href="{{ route('about') }}" class="btn btn-ghost">About the group</a>
        </div>
      </div>
    </div>
  </div>

  <!-- Slide 2: Textile Manufacturing -->
  <div class="hero-slide" data-slide="1" aria-hidden="true">
    <div class="bg" style="background-image:url('{{ asset('assets/img/mfg-facility-overview.jpg') }}')"></div>
    <div class="wrap on-dark">
      <div class="slide-content">
        <span class="eyebrow">RAD Best Manufacturing · Lege-Tafo</span>
        <h1>Precision Production, <span class="serif">Built to Scale.</span></h1>
        <p>High-quality dyed yarns, jacquard woven elastic tapes and finished apparel manufactured under one roof at our 30,000 m² integrated facility in Addis Ababa.</p>
        <div class="ctas">
          <a href="{{ route('manufacturing') }}" class="btn btn-sky">Explore Manufacturing <span class="arr">→</span></a>
          <a href="#divisions" class="btn btn-ghost">Our divisions</a>
        </div>
      </div>
    </div>
  </div>

  <!-- Slide 3: Trading & Interior Solutions -->
  <div class="hero-slide" data-slide="2" aria-hidden="true">
    <div class="bg" style="background-image:url('{{ asset('assets/img/trade-executive-suite.jpg') }}')"></div>
    <div class="wrap on-dark">
      <div class="slide-content">
        <span class="eyebrow">RAD Best Trading · Garad City Mall</span>
        <h1>Inspiring Workspaces, <span class="serif">Turnkey Delivery.</span></h1>
        <p>Modern luxury executive office furniture, architectural glass, FSL LED lighting, window blinds and acoustic carpets with professional installation across Ethiopia.</p>
        <div class="ctas">
          <a href="{{ route('trading') }}" class="btn btn-sky">Explore RAD Best Trading <span class="arr">→</span></a>
          <a href="{{ route('trading') }}#showroom" class="btn btn-ghost">Browse showroom</a>
        </div>
      </div>
    </div>
  </div>

  <!-- Romina-style Slider Controls Bar -->
  <div class="wrap hero-ctrl-bar">
    <div class="hero-ctrls on-dark">
      <div class="hero-counter" data-slide-counter>01 / 03</div>
      <div class="hero-progress" role="progressbar" aria-label="Slide timer">
        <div class="hero-progress-fill" data-slide-progress-fill></div>
      </div>
      <div class="hero-dots">
        <button class="hero-dot active" data-slide-dot="0" aria-label="Go to Coffee slide" aria-selected="true"><span>Coffee</span></button>
        <button class="hero-dot" data-slide-dot="1" aria-label="Go to Manufacturing slide" aria-selected="false"><span>Manufacturing</span></button>
        <button class="hero-dot" data-slide-dot="2" aria-label="Go to Trading slide" aria-selected="false"><span>Trading</span></button>
      </div>
      <div class="hero-arrows">
        <button class="hero-arrow prev" data-slide-prev aria-label="Previous sector">←</button>
        <button class="hero-arrow next" data-slide-next aria-label="Next sector">→</button>
      </div>
    </div>
  </div>

  <div class="scroll-cue">Scroll</div>
</header>

<div class="marquee" aria-hidden="true">
  <div class="track">
    <span>Specialty Ethiopian Coffee</span><span>Dyed Yarns, Fabrics &amp; Garments</span><span>Workspace &amp; Interior Solutions</span><span>Quality at Every Stage</span><span>Trusted Partnerships</span><span>Made in Ethiopia</span>
    <span>Specialty Ethiopian Coffee</span><span>Dyed Yarns, Fabrics &amp; Garments</span><span>Workspace &amp; Interior Solutions</span><span>Quality at Every Stage</span><span>Trusted Partnerships</span><span>Made in Ethiopia</span>
  </div>
</div>

<!-- ABOUT (summary) -->
<section id="about">
  <div class="wrap about-grid">
    <div class="about-media triad rv">
      <div class="panel mfg">
        <img src="{{ asset('assets/img/mfg-facility-overview.jpg') }}" alt="RAD Best Manufacturing 30,000 m² integrated plant in Lege-Tafo" width="1600" height="1067" loading="lazy">
        <span class="pill">Manufacturing</span>
      </div>
      <div class="panel coffee">
        <img src="{{ asset('assets/img/t/coffee-cherries-hands.jpg') }}" alt="Specialty Ethiopian coffee cherries at origin" width="600" height="800" loading="lazy">
        <span class="pill">Coffee Export</span>
      </div>
      <div class="panel trd">
        <img src="{{ asset('assets/img/t/trade-executive-curved.jpg') }}" alt="Modern executive office solutions from RAD Best Trading" width="800" height="450" loading="lazy">
        <span class="pill">Trading &amp; Interiors</span>
      </div>
      <div class="badge-yr"><b>3</b><small>core sectors<br>one standard</small></div>
    </div>
    <div>
      <span class="eyebrow rv">Who we are</span>
      <h2 class="rv d1">One Group. Three Industries. <span class="serif">One Standard.</span></h2>
      <p class="lead rv d2">Founded in 2021 and headquartered at Garad City Mall in Addis Ababa, RAD Best Business Group is a diversified Ethiopian group spanning specialty coffee export, textile manufacturing and workspace solutions. What connects every business is simple: we hold each product, partner and shipment to the same high standard.</p>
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
        <span class="eyebrow rv">Our businesses</span>
        <h2 class="rv d1">Built for <span class="serif">What's Next.</span></h2>
      </div>
      <p class="lead rv d2">Each division serves a distinct market while contributing to one mission. Together they bring expertise, quality and innovation to partners at home and abroad.</p>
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

<!-- GROUP CAPABILITIES (3-sector balance) -->
<section id="journey">
  <div class="wrap">
    <div class="journey-head">
      <div>
        <span class="eyebrow rv">One standard across three sectors</span>
        <h2 class="rv d1">Excellence at Scale, <span class="serif">Across Every Division.</span></h2>
      </div>
      <p class="lead rv d2">From highland specialty coffee washing stations to our 30,000 m² textile plant and modern corporate showroom, RAD Best Business Group delivers dependable quality at every stage.</p>
    </div>
    <div class="steps three">
      <div class="step rv">
        <div class="ph"><img src="{{ asset('assets/img/t/coffee-cherries-hands.jpg') }}" alt="Hands holding freshly picked red coffee cherries" width="600" height="800" loading="lazy"></div>
        <div class="tx">
          <h3>Specialty Coffee Export</h3>
          <p>Origin-direct sourcing from Yirgacheffe, Guji and Sidama, with structured quality assurance and dependable export services for international buyers.</p>
          <a href="{{ route('coffee') }}" class="link-more">Explore Coffee <span class="arr">→</span></a>
        </div>
      </div>
      <div class="step rv d1">
        <div class="ph"><img src="{{ asset('assets/img/t/mfg-spinning-hall.jpg') }}" alt="Automated yarn spinning hall at Lege-Tafo facility" width="800" height="533" loading="lazy"></div>
        <div class="tx">
          <h3>Integrated Manufacturing</h3>
          <p>Yarn dyeing, automated jacquard weaving and finished garments from our 30,000 m² facility in Lege-Tafo, Addis Ababa.</p>
          <a href="{{ route('manufacturing') }}" class="link-more">Explore Manufacturing <span class="arr">→</span></a>
        </div>
      </div>
      <div class="step rv d2">
        <div class="ph"><img src="{{ asset('assets/img/t/trade-executive-suite.jpg') }}" alt="Executive office suite in Garad Mall showroom" width="800" height="452" loading="lazy"></div>
        <div class="tx">
          <h3>Workspace &amp; Interiors</h3>
          <p>Executive furniture, FSL architectural LED lighting, acoustic carpets and glass partitions for corporate and commercial environments.</p>
          <a href="{{ route('trading') }}" class="link-more">Explore Trading <span class="arr">→</span></a>
        </div>
      </div>
    </div>
    <div class="journey-band rv">
      <img src="{{ asset('assets/img/mfg-facility-overview.jpg') }}" alt="Elevated view of the 30,000 m² manufacturing plant and production lines" width="1600" height="1067" loading="lazy">
      <div class="tx on-dark">
        <span class="eyebrow">Group capability</span>
        <h3>Built on Quality, Reliability and Lasting Partnerships.</h3>
        <p>Whether exporting specialty coffee to international roasters, manufacturing textiles for local and export markets, or fitting out corporate headquarters, we hold every deliverable to the same uncompromising standard.</p>
        <a href="{{ route('about') }}" class="link-more">Read our full group story <span class="arr">→</span></a>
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

<!-- CTA -->
<x-cta-band id="contact" image="assets/img/mfg-facility-overview.jpg" width="1600" height="1067">
  <x-slot:title>Together, We Turn Opportunities Into <span class="serif">Lasting Value.</span></x-slot:title>
  Whether you're a roaster looking for exceptional Ethiopian coffee, a brand seeking a reliable manufacturer, or a business furnishing a new space, let's connect and build something stronger together.
  <x-slot:checks><span>Specialty Ethiopian coffee sourcing</span><span>Workspace &amp; interior solutions</span><span>Modern textile manufacturing</span><span>Quality-driven solutions</span></x-slot:checks>
</x-cta-band>

@endsection
