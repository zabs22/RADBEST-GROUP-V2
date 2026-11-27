@extends('layouts.app')

@section('title', 'RAD Best Manufacturing — Dyed Yarns, Fabrics & Garments')
@section('description', 'RAD Best Manufacturing operates a 30,000 m² integrated textile facility in Lege-Tafo, Addis Ababa: yarn dyeing, fabric production and garment manufacturing for local and international markets.')
@section('body_class', 'page-manufacturing')

@push('styles')
    @vite('resources/css/pages/manufacturing.css')
@endpush

@section('content')

<x-page-hero image="assets/img/mfg-facility-overview.jpg" position="center 40%" :crumbs="[['label' => 'Divisions', 'url' => route('home').'#divisions'], ['label' => 'Manufacturing']]" eyebrow="RAD Best Manufacturing">
  <x-slot:title>Supporting Ethiopia's <span class="serif">Growing Textile Industry.</span></x-slot:title>
  Integrated manufacturing capabilities, from yarn dyeing to finished garments, designed to serve both domestic and international markets.
  <x-slot:ctas>
      <a href="#produce" class="btn btn-sky">What we produce <span class="arr">→</span></a>
      <a href="#range" class="btn btn-ghost">See the product range</a>
  </x-slot:ctas>
  <x-slot:stats>
      <div><b>30,000 m²</b><small>Production facility</small></div>
      <div><b>300+</b><small>Employees across the floor</small></div>
      <div><b>3</b><small>Stages under one roof</small></div>
      <div><b>Lege-Tafo</b><small>Addis Ababa</small></div>
  </x-slot:stats>
</x-page-hero>

<!-- INTRO -->
<section id="about-mfg">
  <div class="wrap about-grid">
    <div class="about-media triad rv">
      <div class="tile">
        <img src="{{ asset('assets/img/t/mfg-spinning-hall.jpg') }}" alt="Modern yarn spinning hall with automated machinery at Lege-Tafo" width="800" height="533" loading="lazy">
        <span class="pill">Spinning Hall</span>
      </div>
      <div class="tile">
        <img src="{{ asset('assets/img/t/mfg-tape-inspection.jpg') }}" alt="Operator inspecting jacquard woven elastic tape" width="800" height="533" loading="lazy">
        <span class="pill">Quality Control</span>
      </div>
      <div class="tile">
        <img src="{{ asset('assets/img/t/mfg-garment-floor.jpg') }}" alt="Industrial garment manufacturing stations" width="800" height="533" loading="lazy">
        <span class="pill">Garment Floor</span>
      </div>
    </div>
    <div class="prose">
      <span class="eyebrow rv">Integrated manufacturing</span>
      <h2 class="rv d1">From Yarn to Garment, <span class="serif">in One Production Environment.</span></h2>
      <p class="lead rv d2">RAD Best Manufacturing contributes to Ethiopia's expanding textile and garment sector through integrated manufacturing capabilities designed to serve both domestic and international markets.</p>
      <p class="rv d2">Operating from a 30,000 square meter production facility in the Lege-Tafo area of Addis Ababa, our manufacturing operations include yarn dyeing, fabric production and garment manufacturing. Managing these processes within a single production environment allows us to maintain consistent quality standards, improve operational efficiency and respond effectively to diverse customer requirements.</p>
      <p class="rv d3">Our integrated production model enables clients to work with one manufacturing partner throughout multiple stages of the textile value chain.</p>
    </div>
  </div>
</section>

<!-- WHAT WE PRODUCE -->
<section class="alt" id="produce">
  <div class="wrap">
    <div class="journey-head">
      <div>
        <span class="eyebrow rv">What we produce</span>
        <h2 class="rv d1">Commitment to Quality <span class="serif">and a Diverse Range.</span></h2>
      </div>
      <p class="lead rv d2">Three core production streams that span the textile value chain, manufactured to exact client specifications for domestic and export markets.</p>
    </div>
    <div class="offer-grid">
      <article class="offer rv"><div class="ph"><img src="{{ asset('assets/img/t/mfg-yarn-spindles.jpg') }}" alt="Automated precision yarn spindles and spools" width="800" height="533" loading="lazy"></div><div class="tx"><span class="tagline">01 · Yarn</span><h3>Dyed Yarns</h3><p>High-quality dyed yarns in a range of counts and colours, engineered for apparel knitting, industrial sewing and commercial textile applications.</p></div></article>
      <article class="offer rv d1"><div class="ph"><img src="{{ asset('assets/img/t/mfg-finished-tapes.jpg') }}" alt="Packaged coils of jacquard woven elastic tapes" width="800" height="533" loading="lazy"></div><div class="tx"><span class="tagline">02 · Tapes &amp; Trims</span><h3>Tapes, Elastics &amp; Trims</h3><p>High-speed jacquard woven elastic bands, patterned tapes, threads and trims supporting garment makers with durable, color-fast components.</p></div></article>
      <article class="offer rv d2"><div class="ph"><img src="{{ asset('assets/img/t/mfg-garment-floor.jpg') }}" alt="Industrial sewing stations on the garment production floor" width="800" height="533" loading="lazy"></div><div class="tx"><span class="tagline">03 · Garments</span><h3>Finished Garments</h3><p>Corporate uniforms, industrial workwear, commercial apparel and bespoke garments produced with modern JUKI sewing lines and rigorous finishing standards.</p></div></article>
    </div>
  </div>
</section>

<!-- PROCESS -->
<section class="divisions on-dark" id="process">
  <div class="wrap">
    <div class="div-head">
      <div>
        <span class="eyebrow rv">Our integrated model</span>
        <h2 class="rv d1">One Partner Across the <span class="serif">Textile Value Chain.</span></h2>
      </div>
      <p class="lead rv d2">From raw material processing to finished products, every stage is monitored to ensure consistency, product reliability and customer satisfaction.</p>
    </div>
    <div class="points">
      <div class="point rv"><div class="ic">01</div><h3>Yarn Dyeing</h3><p>High-quality dyed yarns produced in a range of specifications.</p></div>
      <div class="point rv d1"><div class="ic">02</div><h3>Fabric Production</h3><p>Fabrics for garments and for commercial and industrial textiles.</p></div>
      <div class="point rv d2"><div class="ic">03</div><h3>Garment Manufacturing</h3><p>Uniforms, workwear, fashion apparel and custom garments.</p></div>
    </div>
    <div class="journey-band rv">
      <img src="{{ asset('assets/img/mfg-weaving-operators.jpg') }}" alt="Technicians operating automated tape weaving looms at RAD Best Manufacturing" width="1600" height="1067" loading="lazy">
      <div class="tx on-dark">
        <span class="eyebrow">Facility at Lege-Tafo</span>
        <h3>30,000 m² of Integrated Textile Production.</h3>
        <p>Combining modern machinery, skilled Ethiopian technicians, and structured quality assurance to build lasting capacity in domestic manufacturing.</p>
      </div>
    </div>
  </div>
</section>

<!-- RANGE GALLERY -->
<section id="range">
  <div class="wrap">
    <div class="gal-head">
      <div>
        <span class="eyebrow rv">Product range</span>
        <h2 class="rv d1">Threads, Tapes <span class="serif">and Trims.</span></h2>
      </div>
      <a href="{{ route('gallery') }}#manufacturing" class="btn btn-navy rv d2">More factory photos <span class="arr">→</span></a>
    </div>
    <div class="mosaic" data-lightbox>
      <figure class="h2 rv"><img src="{{ asset('assets/img/t/mfg-finished-tapes.jpg') }}" alt="Coils of packaged jacquard elastic tapes" width="800" height="533" data-full="{{ asset('assets/img/mfg-finished-tapes.jpg') }}" loading="lazy"><figcaption>Finished elastic bands &amp; tapes</figcaption></figure>
      <figure class="w2 rv d1"><img src="{{ asset('assets/img/t/mfg-spinning-hall.jpg') }}" alt="Spacious spinning hall with automated machinery" width="800" height="533" data-full="{{ asset('assets/img/mfg-spinning-hall.jpg') }}" loading="lazy"><figcaption>Modern spinning hall</figcaption></figure>
      <figure class="h2 rv d2"><img src="{{ asset('assets/img/t/mfg-ribbons-3.jpg') }}" alt="Jacquard woven elastic tapes" width="533" height="800" data-full="{{ asset('assets/img/mfg-ribbons-3.jpg') }}" loading="lazy"><figcaption>Jacquard woven elastic</figcaption></figure>
      <figure class="rv d1"><img src="{{ asset('assets/img/t/mfg-tape-inspection.jpg') }}" alt="Quality inspection of woven tape" width="800" height="533" data-full="{{ asset('assets/img/mfg-tape-inspection.jpg') }}" loading="lazy"><figcaption>Tape quality check</figcaption></figure>
      <figure class="rv d2"><img src="{{ asset('assets/img/t/mfg-yarn-spindles.jpg') }}" alt="Precision yarn spindles in operation" width="800" height="533" data-full="{{ asset('assets/img/mfg-yarn-spindles.jpg') }}" loading="lazy"><figcaption>Automated yarn spindles</figcaption></figure>
      <figure class="w2 rv"><img src="{{ asset('assets/img/t/mfg-garment-floor.jpg') }}" alt="Industrial sewing line on the garment floor" width="800" height="533" data-full="{{ asset('assets/img/mfg-garment-floor.jpg') }}" loading="lazy"><figcaption>Garment production floor</figcaption></figure>
      <figure class="w2 rv d1"><img src="{{ asset('assets/img/t/mfg-facility-overview.jpg') }}" alt="Elevated view of the 30,000 m² textile manufacturing facility" width="800" height="533" data-full="{{ asset('assets/img/mfg-facility-overview.jpg') }}" loading="lazy"><figcaption>Lege-Tafo facility floor</figcaption></figure>
    </div>
  </div>
</section>

<!-- QUALITY + PEOPLE -->
<section class="alt" id="quality">
  <div class="wrap split">
    <div class="prose">
      <span class="eyebrow rv">Commitment to quality</span>
      <h2 class="rv d1">Quality Management, <span class="serif">Built Into the Line.</span></h2>
      <p class="rv d2">Quality management is integrated throughout our manufacturing operations. From raw material processing to finished products, every stage is monitored to ensure consistency, product reliability and customer satisfaction.</p>
      <p class="rv d2">By combining modern production facilities with skilled personnel and standardized quality procedures, we deliver textile products that meet the requirements of both local manufacturers and international buyers.</p>
    </div>
    <div class="prose">
      <span class="eyebrow rv">Investing in people and industry</span>
      <h2 class="rv d1">300+ Jobs, <span class="serif">and Growing.</span></h2>
      <p class="rv d2">With a workforce of more than 300 employees, RAD Best Manufacturing contributes to employment creation while supporting the continued development of Ethiopia's textile industry.</p>
      <p class="rv d2">Alongside expanding production capacity, we continue to invest in workforce development, operational improvement and manufacturing capability, strengthening both our business and the broader industrial ecosystem in which we operate.</p>
    </div>
  </div>
</section>

<!-- TESTIMONIAL -->
<section class="testi tight">
  <div class="wrap">
    <x-testimonial-slider :items="['amaga']" />
  </div>
</section>

<x-cta-band id="enquire" image="assets/img/mfg-thread.jpg" width="1800" height="1200">
  <x-slot:title>Looking for a Reliable <span class="serif">Textile Partner?</span></x-slot:title>
  Tell us about your yarn, fabric or garment requirements and our Lege-Tafo team will get back to you.
  <x-slot:checks><span>Dyed yarns</span><span>Fabrics</span><span>Uniforms, workwear &amp; custom garments</span><span>Local and export orders</span></x-slot:checks>
</x-cta-band>

@endsection
