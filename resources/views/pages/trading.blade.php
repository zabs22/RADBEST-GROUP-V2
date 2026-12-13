@extends('layouts.app')

@section('title', 'RAD Best Trading | Workspace & Interior Solutions')
@section('description', 'RAD Best Trading supplies office furniture, architectural glass, FSL LED lighting, window blinds, carpets and façade systems, with installation and after-sales support across Ethiopia.')
@section('body_class', 'page-trading')

@push('styles')
    @vite('resources/css/pages/trading.css')
@endpush

@section('content')

<x-page-hero image="assets/img/trade-executive-suite.jpg" position="center 45%" :crumbs="[['label' => 'Divisions', 'url' => route('home').'#divisions'], ['label' => 'Trading']]" eyebrow="RAD Best Trading">
  <x-slot:title>Workspace &amp; Interior Solutions <span class="serif">for Modern Businesses.</span></x-slot:title>
  A well-designed workspace supports productivity, collaboration and the professional image of an organization. We supply furniture and interior solutions that combine functionality, durability and contemporary design.
  <x-slot:ctas>
      <a href="#offer" class="btn btn-sky">What we offer <span class="arr">→</span></a>
      <a href="#showroom" class="btn btn-ghost">Browse the showroom</a>
      <a href="https://www.radbesttrading.com/" target="_blank" rel="noopener" class="btn btn-ghost" title="Visit the RAD Best Trading website">Visit www.radbesttrading.com <span class="arr" aria-hidden="true">↗</span></a>
  </x-slot:ctas>
  <x-slot:stats>
      <div><b>7+</b><small>Product categories</small></div>
      <div><b>FSL</b><small>Authorised LED lighting agent</small></div>
      <div><b>1st &amp; 3rd</b><small>Showroom floors, Garad City Mall</small></div>
      <div><b>One-stop</b><small>Plan, supply, install, support</small></div>
  </x-slot:stats>
</x-page-hero>

<!-- INTRO -->
<section id="about-trading">
  <div class="wrap about-grid">
    <div class="about-media triad rv">
      <div class="tile">
        <img src="{{ asset('assets/img/t/trade-executive-curved.jpg') }}" alt="Contemporary executive desk in sunlit corner office" width="800" height="450" loading="lazy">
        <span class="pill">Executive Suites</span>
      </div>
      <div class="tile">
        <img src="{{ asset('assets/img/t/trade-lounge-swivel.jpg') }}" alt="Tan ergonomic leather swivel chairs with occasional table" width="800" height="450" loading="lazy">
        <span class="pill">Lounge Seating</span>
      </div>
      <div class="tile">
        <img src="{{ asset('assets/img/t/trade-meeting-2.jpg') }}" alt="Boardroom conference table and leather chairs" width="800" height="454" loading="lazy">
        <span class="pill">Boardroom Systems</span>
      </div>
    </div>
    <div class="prose">
      <span class="eyebrow rv">Our approach</span>
      <h2 class="rv d1">Complete Workplaces, <span class="serif">Sourced and Installed.</span></h2>
      <p class="lead rv d2">Through RAD Best Trading, we supply workspace and interior solutions that combine functionality, durability and contemporary design for commercial, institutional and corporate environments across Ethiopia.</p>
      <p class="rv d2">Our product portfolio includes office furniture, architectural glass systems, lighting solutions, façade cladding, window blinds, office carpets and professional installation materials sourced from trusted manufacturers. By combining quality products with technical support and installation services, we provide clients with complete workplace solutions tailored to their operational requirements.</p>
      <div class="chips rv d3"><span>Office furniture</span><span>FSL lighting</span><span>Window blinds</span><span>Carpet tiles</span><span>Wacker sealant</span><span>Facade systems</span></div>
    </div>
  </div>
</section>

<!-- WHAT WE OFFER -->
<section class="alt" id="offer">
  <div class="wrap">
    <div class="journey-head">
      <div>
        <span class="eyebrow rv">What we offer</span>
        <h2 class="rv d1">Everything for a <span class="serif">Success-Inspiring Workspace.</span></h2>
      </div>
      <p class="lead rv d2">Each product is selected for functionality, durability and long-term performance, and meets industry standards for safety, quality and contemporary design.</p>
    </div>
    <div class="offer-grid">
      <article class="offer rv">
        <div class="ph"><img src="{{ asset('assets/img/t/trade-offer-furniture.jpg') }}" alt="Ergonomic tan leather executive chair and modern office desk" width="800" height="1200" loading="lazy" style="object-position:center 42%"></div>
        <div class="tx">
          <span class="tagline">01 · Furniture</span>
          <h3>Office Furniture</h3>
          <p>Ergonomic seating, executive desks and storage systems built for everyday comfort at work, along with custom-fitted pieces tailored to your floor plan.</p>
        </div>
      </article>
      <article class="offer rv d1">
        <div class="ph"><img src="{{ asset('assets/img/t/trade-offer-lighting.jpg') }}" alt="FSL matte black architectural track spotlight bar" width="800" height="800" loading="lazy" style="object-position:center 28%"></div>
        <div class="tx">
          <span class="tagline">02 · Lighting</span>
          <h3>FSL Lighting</h3>
          <p>As the exclusive distributor in Ethiopia for FSL (established in 1958), we supply indoor, commercial, industrial, outdoor and smart LED lighting backed by manufacturer warranties.</p>
        </div>
      </article>
      <article class="offer rv d2">
        <div class="ph"><img src="{{ asset('assets/img/t/trade-offer-blinds.jpg') }}" alt="Modern grey fabric roller window blind assembly" width="800" height="1156" loading="lazy" style="object-position:center 35%"></div>
        <div class="tx">
          <span class="tagline">03 · Blinds</span>
          <h3>Window Blinds</h3>
          <p>Made-to-size roller, zebra and venetian blinds that soften daylight, add privacy when needed and finish commercial windows cleanly.</p>
        </div>
      </article>
      <article class="offer rv">
        <div class="ph"><img src="{{ asset('assets/img/t/trade-offer-carpet.jpg') }}" alt="Stacked 500x500 mm modular commercial carpet tiles" width="750" height="917" loading="lazy"></div>
        <div class="tx">
          <span class="tagline">04 · Flooring</span>
          <h3>Carpet Tiles</h3>
          <p>Precision-cut 500 × 500 mm modular carpet tiles installed individually on-site. Quiet underfoot, hard-wearing and easy to swap out piece by piece if a spot is ever stained.</p>
        </div>
      </article>
      <article class="offer rv d1">
        <div class="ph"><img src="{{ asset('assets/img/t/trade-offer-sealant.jpg') }}" alt="WACKER GP General Purpose silicone sealant cartridge" width="800" height="1067" loading="lazy" style="object-position:center 58%"></div>
        <div class="tx">
          <span class="tagline">05 · Sealants</span>
          <h3>Wacker Sealant</h3>
          <p>Genuine German-made WACKER silicone and polymer sealants from Ethiopia's official exclusive distributor, built for structural glazing, sanitary joints and demanding site work.</p>
        </div>
      </article>
      <article class="offer rv d2">
        <div class="ph"><img src="{{ asset('assets/img/t/trade-offer-facade.jpg') }}" alt="Glass and aluminium commercial curtain wall facade" width="800" height="600" loading="lazy"></div>
        <div class="tx">
          <span class="tagline">06 · Facade</span>
          <h3>Facade Systems</h3>
          <p>Complete aluminium and glass solutions from exterior to interior: curtain walls, shopfronts, doors, windows and frameless office partitions for commercial builds.</p>
        </div>
      </article>
      <article class="offer span-all featured rv d1">
        <div class="ph">
          <img src="{{ asset('assets/img/trade-conference-boardroom.jpg') }}" alt="Executive boardroom suite from RAD Best Trading" width="800" height="454" loading="lazy">
        </div>
        <div class="tx">
          <span class="tagline">Explore Our Full Range</span>
          <h3>We Source Workplace Products From Trusted Manufacturers.</h3>
          <p>Discover our comprehensive catalog of commercial furniture, architectural glass, lighting and custom fit-outs on our dedicated trading platform.</p>
          <div class="ctas">
            <a href="https://www.radbesttrading.com/" target="_blank" rel="noopener" class="btn btn-sky">Explore our RAD Best Trading <span class="arr">→</span></a>
            <a href="{{ route('contact') }}" class="btn btn-ghost">Talk to our team</a>
          </div>
        </div>
      </article>
    </div>
  </div>
</section>

<!-- SHOWROOM GALLERY -->
<section id="showroom">
  <div class="wrap">
    <div class="gal-head">
      <div>
        <span class="eyebrow rv">The furniture collection</span>
        <h2 class="rv d1">Designed for Work, <span class="serif">Built to Last.</span></h2>
      </div>
      <p class="lead rv d2">Executive desks, boardroom tables, ergonomic chairs and lounge seating from our showroom at Garad City Mall. Click any image to view it full size.</p>
    </div>
    <div class="mason" data-lightbox>
      <x-mason-figure file="trade-executive-suite.jpg" cat="trading" label="Executive" alt="Walnut executive desk with illuminated shelving and skyline view" caption="Executive suite in Garad Mall showroom" w="800" h="452" />
      <x-mason-figure file="trade-executive-curved.jpg" cat="trading" label="Executive" alt="Contemporary curved executive desk" caption="Executive curved desk" w="800" h="450" />
      <x-mason-figure file="trade-lounge-leather.jpg" cat="trading" label="Lounge" alt="Black leather sofa and armchairs in executive lounge" caption="Executive leather lounge suite" w="800" h="450" />
      <x-mason-figure file="trade-lounge-swivel.jpg" cat="trading" label="Seating" alt="Tan leather ergonomic swivel chairs" caption="Reception lounge armchairs" w="800" h="450" />
      <x-mason-figure file="trade-workstation-minimal.jpg" cat="trading" label="Workstation" alt="Minimalist executive desk with chrome cantilever chairs" caption="Modern executive workstation" w="800" h="450" />
      <x-mason-figure file="trade-executive-modern.jpg" cat="trading" label="Executive" alt="Contemporary executive desk with city backdrop" caption="Contemporary executive desk" w="800" h="450" />
      <x-mason-figure file="trade-meeting-2.jpg" cat="trading" label="Meeting" alt="Conference table with leather chairs" caption="Boardroom table &amp; chairs" w="800" h="454" />
      <x-mason-figure file="trade-ring-chandelier.jpg" cat="trading" label="Lighting" alt="FSL gold ring architectural LED chandelier" caption="FSL architectural LED lighting" w="800" h="798" />
      <x-mason-figure file="trade-carpet-tiles.jpg" cat="trading" label="Flooring" alt="Commercial carpet tiles in multiple colours" caption="Commercial carpet tile collection" w="647" h="800" />
      <x-mason-figure file="trade-meeting-1.jpg" cat="trading" label="Meeting" alt="Large boardroom table with leather chairs" caption="Meeting table in showroom" w="800" h="450" />
    </div>
    <div class="center rv"><a href="{{ route('gallery') }}#trading" class="btn btn-navy">See all trading photos <span class="arr">→</span></a></div>
  </div>
</section>

<!-- SERVICE APPROACH -->
<section class="divisions on-dark" id="service">
  <div class="wrap">
    <div class="div-head">
      <div>
        <span class="eyebrow rv">Our service approach</span>
        <h2 class="rv d1">Beyond Product Supply, <span class="serif">Through the Whole Project.</span></h2>
      </div>
      <p class="lead rv d2">By combining quality products with responsive customer service and technical expertise, we help organizations create efficient, functional and professional work environments.</p>
    </div>
    <div class="points">
      <div class="point rv"><div class="ic">01</div><h3>Consultation &amp; Workspace Planning</h3><p>We start with your operational needs and plan the space around how your people work.</p></div>
      <div class="point rv d1"><div class="ic">02</div><h3>Product Selection</h3><p>The right furniture, glass, lighting and finishes chosen for function, durability and design.</p></div>
      <div class="point rv d2"><div class="ic">03</div><h3>Procurement &amp; Delivery</h3><p>Products sourced from trusted manufacturers and delivered to your site.</p></div>
      <div class="point rv"><div class="ic">04</div><h3>Professional Installation</h3><p>Technical support and installation services for complete, ready-to-use workplaces.</p></div>
      <div class="point rv d1"><div class="ic">05</div><h3>After-Sales Support</h3><p>Responsive service that keeps your workspace performing long after handover.</p></div>
      <div class="point rv d2"><div class="ic"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l1.5-5h15L21 9M3 9v11h18V9M3 9h18M9 20v-6h6v6"/></svg></div><h3>Visit Our Showroom</h3><p>Wello Sefer, Garad City Mall, 1st and 3rd Floor, Addis Ababa, Ethiopia.</p></div>
    </div>
    <div class="journey-band rv">
      <img src="{{ asset('assets/img/trade-meeting-1.jpg') }}" alt="Large boardroom table with leather chairs" width="1672" height="941" loading="lazy">
      <div class="tx on-dark"><span class="eyebrow">One-stop solution</span><h3>"It truly is your one-stop solution for creating success-inspiring workspaces."</h3></div>
    </div>
  </div>
</section>

<!-- TESTIMONIAL -->
<section class="testi tight">
  <div class="wrap">
    <div class="center"><span class="eyebrow rv">Trusted by leading organizations</span><h2 class="rv d1">Built on <span class="serif">Long-Term Relationships.</span></h2></div>
    <x-testimonial-slider :items="['eeig']" />
  </div>
</section>

<x-cta-band id="enquire" image="assets/img/trade-exec-3.jpg" width="1672" height="941">
  <x-slot:title>Let's Create a Workspace That <span class="serif">Inspires Success.</span></x-slot:title>
  Tell us about your office, building or project and RAD Best Trading will plan, supply and install the right solution.
  <x-slot:checks><span>Showroom: Garad City Mall, 1st &amp; 3rd Floor, Wello Sefer</span><span>Authorised FSL LED lighting agent</span><span>Installation &amp; after-sales support</span></x-slot:checks>
</x-cta-band>

@endsection
