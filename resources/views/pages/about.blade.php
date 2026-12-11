@extends('layouts.app')

@section('title', 'About Us — RAD Best Business Group')
@section('description', 'About RAD Best Business Group: founded in 2021 in Addis Ababa, a diversified Ethiopian group in specialty coffee export, textile manufacturing and workspace solutions.')
@section('body_class', 'page-about')

@push('styles')
    @vite('resources/css/pages/about.css')
@endpush

@section('content')

<!-- HERO — living gallery wall. Photos come from config/gallery.php via PageController::galleryWall().
     Each column's photos are rendered twice so the scroll loops seamlessly. -->
<header class="hero page about-hero" id="top">
  <div class="ah-wall" aria-hidden="true">
    <div class="ah-tilt">
      @foreach ($wallColumns as $col => $photos)
      <div class="ah-col">
        <div class="ah-track">
          @foreach ([0, 1] as $copy)
            @foreach ($photos as $i => $photo)
            <a class="ah-tile" href="{{ route('gallery') }}" tabindex="-1" style="--ar:{{ $photo['w'] }}/{{ $photo['h'] }}">
              <img src="{{ asset('assets/img/t/' . $photo['file']) }}" alt="" width="{{ $photo['w'] }}" height="{{ $photo['h'] }}" @if($copy || $i > 2) loading="lazy" @endif decoding="async">
              <span class="ah-cap"><small>{{ ucfirst($photo['cat']) }} · {{ $photo['label'] }}</small>{{ $photo['caption'] }}</span>
            </a>
            @endforeach
          @endforeach
        </div>
      </div>
      @endforeach
    </div>
  </div>
  <div class="ah-veil" aria-hidden="true"></div>

  <div class="wrap on-dark ah-content">
    <div class="crumbs rv"><a href="{{ route('home') }}">Home</a><i>/</i><span>About us</span></div>
    <span class="eyebrow rv">About us</span>
    <h1 class="rv d1">A Group Built on Ethiopia's <span class="serif">Greatest Strengths.</span></h1>
    <p class="rv d2">Founded in 2021, RAD Best Business Group is a diversified Ethiopian business group operating across specialty coffee export, textile manufacturing, and workspace and interior solutions.</p>
    <div class="ctas rv d3">
      <a href="{{ route('gallery') }}" class="btn btn-sky">Explore the gallery <span class="arr">→</span></a>
      <a href="#story" class="btn btn-ghost">Our story</a>
    </div>
    <div class="hero-stats rv d4">
      <div><b>2021</b><small>Founded in Addis Ababa</small></div>
      <div><b>3</b><small>Core business divisions</small></div>
      <div><b>300+</b><small>Employees</small></div>
      <div><b>Global</b><small>Export &amp; trade reach</small></div>
    </div>
  </div>
</header>

<!-- STORY -->
<!-- Arched windows fan open when revealed (.rv → .in); styles in resources/css/pages/about.css (.story-lux) -->
<section id="story" class="story-lux">
  <span class="sl-ghost" aria-hidden="true">2021</span>
  <div class="wrap sl-grid">
    <div class="sl-arches rv">
      <a class="sl-arch a1" href="{{ route('manufacturing') }}">
        <img src="{{ asset('assets/img/t/mfg-yarn-cones.jpg') }}" alt="Dyed yarn cones at RAD Best Manufacturing" width="650" height="800" loading="lazy">
        <span class="sl-tag"><em>02</em>Manufacturing</span>
      </a>
      <a class="sl-arch a2" href="{{ route('coffee') }}">
        <img src="{{ asset('assets/img/t/coffee-team-bed.jpg') }}" alt="RAD Best team member turning coffee cherries on a drying bed" width="600" height="800" loading="lazy">
        <span class="sl-tag"><em>01</em>Coffee Export</span>
      </a>
      <a class="sl-arch a3" href="{{ route('trading') }}">
        <img src="{{ asset('assets/img/t/trade-desk-corner.jpg') }}" alt="Executive desk from RAD Best Trading" width="450" height="800" loading="lazy">
        <span class="sl-tag"><em>03</em>Trading</span>
      </a>
      <div class="sl-seal" aria-hidden="true">
        <svg viewBox="0 0 120 120">
          <defs><path id="slSealPath" d="M60 60 m-47 0 a47 47 0 1 1 94 0 a47 47 0 1 1 -94 0"/></defs>
          <text><textPath href="#slSealPath" textLength="292" lengthAdjust="spacing">EST. 2021 · ADDIS ABABA · RAD BEST · </textPath></text>
        </svg>
        <b>2021</b>
      </div>
    </div>

    <div class="sl-copy">
      <span class="eyebrow rv">Our story</span>
      <h2 class="rv d1">Ethiopia's Strengths, <span class="serif">on the World Stage.</span></h2>
      <p class="lead rv d2">Founded in 2021 and headquartered at Garad City Mall in Addis Ababa, RAD Best Business Group is a diversified Ethiopian group spanning specialty coffee export, textile manufacturing and workspace solutions. What connects every business is simple: we hold each product, partner and shipment to the same high standard.</p>
      <ol class="sl-sectors rv d3">
        <li><a href="{{ route('coffee') }}"><em>01</em><span><b>Specialty Coffee Export</b><small>Yirgacheffe · Guji · Sidama</small></span><i aria-hidden="true">→</i></a></li>
        <li><a href="{{ route('manufacturing') }}"><em>02</em><span><b>Textile Manufacturing</b><small>Yarns · elastic tapes · garments</small></span><i aria-hidden="true">→</i></a></li>
        <li><a href="{{ route('trading') }}"><em>03</em><span><b>Workspace &amp; Interiors</b><small>Furniture · glass · lighting · carpets</small></span><i aria-hidden="true">→</i></a></li>
      </ol>
    </div>
  </div>
</section>

<!-- WHO WE ARE -->
<section class="alt" id="who">
  <div class="wrap split">
    <div class="prose">
      <span class="eyebrow rv">Who we are</span>
      <h2 class="rv d1">Three Divisions, <span class="serif">One Operating Standard.</span></h2>
      <p class="rv d2">RAD Best Business Group is headquartered at Garad City Mall in Addis Ababa and operates through three core business divisions (RAD Best Coffee, RAD Best Trading and RAD Best Manufacturing), supported by dedicated export operations.</p>
      <p class="rv d2">Although each business serves a distinct market, they are united by shared operational standards, quality management practices, and a commitment to responsible business conduct. This integrated approach lets the Group stay consistent while responding to the needs of clients in different industries.</p>
      <p class="rv d3">Over the years, RAD Best has built relationships with international coffee buyers, construction companies, manufacturers, and commercial organizations throughout Ethiopia. The Group has also received recognition from the Ethiopian Ministry of Revenue for its consistent tax compliance.</p>
    </div>
    <div class="facts">
      <div class="fact rv"><b>Headquarters</b><span>Garad City Mall, 5th Floor, Wello Sefer, Addis Ababa.</span></div>
      <div class="fact rv d1"><b>RAD Best Coffee</b><span>Connecting global buyers with premium Ethiopian specialty coffees.</span></div>
      <div class="fact rv d2"><b>RAD Best Trading</b><span>Modern workspace, architectural and interior solutions.</span></div>
      <div class="fact rv d3"><b>RAD Best Manufacturing</b><span>High-quality dyed yarns, textile products and garments.</span></div>
      <div class="sector-trio rv d3">
        <div class="trio-item">
          <img src="{{ asset('assets/img/t/coffee-team-workers.jpg') }}" alt="RAD Best Coffee team at the highland drying beds" width="800" height="450" loading="lazy">
          <span class="pill">Coffee</span>
        </div>
        <div class="trio-item">
          <img src="{{ asset('assets/img/t/mfg-weaving-operators.jpg') }}" alt="RAD Best Manufacturing textile production facility" width="800" height="533" loading="lazy">
          <span class="pill">Manufacturing</span>
        </div>
        <div class="trio-item">
          <img src="{{ asset('assets/img/t/trade-executive-suite.jpg') }}" alt="RAD Best Trading workspace showroom" width="800" height="452" loading="lazy">
          <span class="pill">Trading</span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- VISION / MISSION -->
<!-- Vision & Mission: horizon arc + compass between two cards (styles: about.css → .vm-lux) -->
<section class="divisions on-dark vm-lux" id="vision">
  <svg class="vm-horizon" viewBox="0 0 1440 320" preserveAspectRatio="none" aria-hidden="true">
    <defs>
      <linearGradient id="vmArc" x1="0" x2="1">
        <stop offset="0" stop-color="#E4CFA0" stop-opacity="0"/>
        <stop offset=".5" stop-color="#E4CFA0" stop-opacity=".7"/>
        <stop offset="1" stop-color="#A9C8E6" stop-opacity="0"/>
      </linearGradient>
      <radialGradient id="vmGlow" cx=".5" cy="1" r=".6">
        <stop offset="0" stop-color="#E4CFA0" stop-opacity=".22"/>
        <stop offset="1" stop-color="#E4CFA0" stop-opacity="0"/>
      </radialGradient>
    </defs>
    <ellipse cx="720" cy="330" rx="820" ry="260" fill="url(#vmGlow)"/>
    <path id="vmArcPath" d="M-40 320 Q 720 -30 1480 320" fill="none" stroke="url(#vmArc)" stroke-width="1.2" vector-effect="non-scaling-stroke"/>
    <circle r="4" fill="#E4CFA0" class="vm-sun">
      <animateMotion dur="16s" repeatCount="indefinite" rotate="auto"><mpath href="#vmArcPath"/></animateMotion>
    </circle>
  </svg>
  <div class="wrap">
    <div class="div-head">
      <div>
        <span class="eyebrow rv">Unlocking Ethiopia's potential</span>
        <h2 class="rv d1">Where We're Headed, <span class="serif">and Why.</span></h2>
      </div>
      <p class="lead rv d2">Since its establishment, RAD Best has pursued a long-term vision of contributing to Ethiopia's industrial and commercial development through businesses that create measurable value, supported by long-term investment in people, infrastructure and operational systems.</p>
    </div>
    <div class="vm">
      <article class="vm-card rv">
        <img src="{{ asset('assets/img/t/coffee-aerial.jpg') }}" alt="" width="800" height="450" loading="lazy">
        <span class="vm-water" aria-hidden="true">Vision</span>
        <header class="vm-label"><em>01</em><i></i><span>Our vision</span></header>
        <h3 class="vm-title serif">Vision</h3>
        <p>To become East Africa's most trusted and diversified business group, recognized for operational excellence, quality, and sustainable growth.</p>
        <ul class="vm-keys"><li>Most trusted</li><li>Diversified</li><li>Operational excellence</li><li>Sustainable growth</li></ul>
      </article>

      <div class="vm-compass" aria-hidden="true">
        <svg viewBox="0 0 120 120">
          <circle class="vm-ticks" cx="60" cy="60" r="54"/>
          <circle cx="60" cy="60" r="44" class="vm-ring"/>
          <text x="60" y="27" text-anchor="middle">N</text>
          <g class="vm-needle"><path d="M60 22 L66 60 L60 98 L54 60 Z"/><path class="s" d="M60 60 L66 60 L60 98 L54 60 Z"/><circle cx="60" cy="60" r="4"/></g>
        </svg>
      </div>

      <article class="vm-card rv d1">
        <img src="{{ asset('assets/img/t/mfg-weaving-operators.jpg') }}" alt="" width="800" height="533" loading="lazy">
        <span class="vm-water" aria-hidden="true">Mission</span>
        <header class="vm-label"><em>02</em><i></i><span>Our mission</span></header>
        <h3 class="vm-title serif">Mission</h3>
        <p>To provide products and services that exceed customer expectations while actively contributing to Ethiopia's industrialization, long-term economic growth, and global competitiveness.</p>
        <ul class="vm-keys"><li>Beyond expectations</li><li>Industrialization</li><li>Economic growth</li><li>Global competitiveness</li></ul>
      </article>
    </div>
  </div>
</section>

<!-- WHY CHOOSE -->
<section id="why">
  <div class="wrap">
    <div class="journey-head">
      <div>
        <span class="eyebrow rv">Why choose RAD Best?</span>
        <h2 class="rv d1">Diversified Capabilities, <span class="serif">Consistent Standards.</span></h2>
      </div>
      <p class="lead rv d2">Organizations choose RAD Best because we combine diversified capabilities with consistent operational standards, allowing us to deliver dependable products and services across multiple industries.</p>
    </div>
    {{-- Bento grid; [data-spotlight] cards get a cursor-following gold glow
         (resources/js/components/spotlight.js, styles: about.css → .why-bento) --}}
    <div class="why-bento">
      <article class="wb-card wb-feature rv" data-spotlight>
        <span class="wb-num" aria-hidden="true">01</span>
        <div class="wb-faces" aria-hidden="true">
          <img src="{{ asset('assets/img/t/coffee-cherries-hands.jpg') }}" alt="" width="600" height="800" loading="lazy">
          <img src="{{ asset('assets/img/t/mfg-yarn-cones.jpg') }}" alt="" width="650" height="800" loading="lazy">
          <img src="{{ asset('assets/img/t/trade-executive-curved.jpg') }}" alt="" width="800" height="450" loading="lazy">
        </div>
        <h3>Integrated Business Model</h3>
        <p>Operations across coffee exports, manufacturing and trading give clients a partner that understands complex supply chains, quality management and international business requirements.</p>
        <ul class="wb-tags"><li>Coffee exports</li><li>Manufacturing</li><li>Trading</li></ul>
      </article>

      <article class="wb-card rv d1" data-spotlight>
        <span class="wb-num" aria-hidden="true">02</span>
        <span class="wb-ic" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="9" cy="12" r="5.5"/><circle cx="15" cy="12" r="5.5"/></svg></span>
        <h3>Reliable Partnerships</h3>
        <p>Successful business relationships are built on transparency, responsiveness and accountability, working closely with customers and partners for long-term collaboration.</p>
      </article>

      <article class="wb-card rv" data-spotlight>
        <span class="wb-num" aria-hidden="true">03</span>
        <span class="wb-ic" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 2.5l7.5 3v6c0 4.6-3.2 8.4-7.5 10-4.3-1.6-7.5-5.4-7.5-10v-6z"/><path d="M8.5 12l2.5 2.5 4.5-5"/></svg></span>
        <h3>Commitment to Quality</h3>
        <p>From sourcing and production to logistics and customer service, our processes are designed to ensure consistency, traceability and compliance with industry standards.</p>
      </article>

      <article class="wb-card rv d1" data-spotlight>
        <span class="wb-num" aria-hidden="true">04</span>
        <span class="wb-ic" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="9" cy="8" r="3.2"/><path d="M3.5 19c.6-3.2 2.8-5 5.5-5s4.9 1.8 5.5 5"/><circle cx="16.5" cy="9" r="2.5"/><path d="M15.5 14.2c2.6-.3 4.5 1.3 5 4.3"/></svg></span>
        <h3>Experienced Team</h3>
        <p>A multidisciplinary team with expertise in manufacturing, international trade, coffee exports, procurement and project delivery.</p>
      </article>

      <article class="wb-card rv d2" data-spotlight>
        <span class="wb-num" aria-hidden="true">05</span>
        <span class="wb-ic" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 3v18M7 21h10M4 7h16"/><path d="M6.5 7l-3 6.5a3 3 0 0 0 6 0z"/><path d="M17.5 7l-3 6.5a3 3 0 0 0 6 0z"/></svg></span>
        <h3>Responsible Business Practices</h3>
        <p>Regulatory compliance, ethical conduct and responsible corporate governance have built the trust of customers, suppliers and government institutions alike.</p>
      </article>

      <div class="wb-cta rv">
        <div>
          <span class="wb-cta-eyebrow">Work with us</span>
          <h3>Let's Build Something <span class="serif">Together.</span></h3>
        </div>
        <a href="{{ route('contact') }}" class="btn btn-sky">Contact us <span class="arr">→</span></a>
      </div>
    </div>
  </div>
</section>

<!-- TEAM -->
<section class="alt" id="team">
  <div class="wrap">
    <div class="journey-head">
      <div>
        <span class="eyebrow rv">Team members</span>
        <h2 class="rv d1">Executive <span class="serif">Team.</span></h2>
      </div>
      <p class="lead rv d2">Our multidisciplinary leadership brings together expertise in manufacturing, international trade, finance, people and project delivery.</p>
    </div>
    {{-- Executive cards hanging from a gold line; monogram = first letter of each name part.
         Styles: resources/css/pages/about.css → .team-lux --}}
    @php
      $team = [
        ['name' => 'Dereje Getachew', 'role' => 'Human Resources'],
        ['name' => 'Samuel Abebe', 'role' => 'Deputy Manager'],
        ['name' => 'Kitachew Eskeziya', 'role' => 'General Manager (Factory)'],
        ['name' => 'Fasika Baye', 'role' => 'CFO (Chief Financial Officer)'],
      ];
    @endphp
    <div class="team-lux">
      <div class="tl-line" aria-hidden="true"><i></i></div>
      <ul class="tl-grid">
        @foreach ($team as $i => $member)
        <li class="tl-item rv @if($i) d{{ $i }} @endif">
          <div class="tl-card">
            <span class="tl-no" aria-hidden="true">{{ sprintf('%02d', $i + 1) }}</span>
            <span class="tl-mono" aria-hidden="true">
              <svg viewBox="0 0 120 120"><circle class="r1" cx="60" cy="60" r="56"/><circle class="r2" cx="60" cy="60" r="47"/></svg>
              <b>{{ collect(explode(' ', $member['name']))->map(fn ($part) => mb_substr($part, 0, 1))->join('') }}</b>
            </span>
            <i class="tl-rule" aria-hidden="true"></i>
            <h3>{{ $member['name'] }}</h3>
            <p>{{ $member['role'] }}</p>
          </div>
        </li>
        @endforeach
      </ul>
    </div>
  </div>
</section>

<!-- RESPONSIBILITY -->
<section id="responsibility">
  <div class="wrap">
    <div class="split">
      <div class="prose">
        <span class="eyebrow rv">Corporate responsibility</span>
        <h2 class="rv d1">Responsible Business, <span class="serif">in Practice.</span></h2>
        <p class="rv d2">Responsible business practices are integral to the way we operate. We maintain high standards of corporate governance, regulatory compliance and financial accountability across all divisions, and have received consecutive recognition from the Ethiopian Ministry of Revenue for timely tax compliance.</p>
        <p class="rv d2">Our coffee export operations comply with the requirements of the Ethiopian Coffee and Tea Authority and the Ministry of Trade and Regional Integration, while our trading division continues to build long-term relationships with leading organizations, including EEIG Construction.</p>
      </div>
      <div class="csr-list">
        <div class="point rv"><div class="ic"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2l3 6.5 7 .9-5.1 4.8 1.3 6.9L12 17.8 5.8 21l1.3-6.9L2 9.4l7-.9z"/></svg></div><h3>Learning Spaces for Children</h3><p>Through our recent CSR initiatives, we donated classroom seating to a kindergarten in Sheger City to improve everyday learning conditions.</p></div>
        <div class="point rv d1"><div class="ic"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M8 12l3 3 5-6"/><circle cx="12" cy="12" r="10"/></svg></div><h3>Supporting a School in Amhara</h3><p>Expanding our reach to the Amhara Region, we supported the construction and establishment of a school, including teaching and learning materials.</p></div>
      </div>
    </div>
  </div>
</section>

@endsection
