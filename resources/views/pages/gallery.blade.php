@extends('layouts.app')

@section('title', 'Gallery — RAD Best Business Group')
@section('description', 'Photo gallery of RAD Best Business Group: Ethiopian coffee at origin, workspace and furniture from RAD Best Trading, textile manufacturing and our people.')
@section('body_class', 'page-gallery')

@push('styles')
    @vite('resources/css/pages/gallery.css')
@endpush

@push('scripts')
    @vite('resources/js/pages/gallery.js')
@endpush

@section('content')

{{-- HERO — 3D photo carousel ring (drag to spin: resources/js/pages/gallery.js) --}}
<header class="hero page gal-hero" id="top">
  <div class="gh-glow" aria-hidden="true"></div>
  <div class="wrap on-dark gh-grid">
    <div class="gh-text">
      <div class="crumbs rv"><a href="{{ route('home') }}">Home</a><i>/</i><span>Gallery</span></div>
      <span class="eyebrow rv">Gallery</span>
      <h1 class="rv d1">The Group, <span class="serif">in Pictures.</span></h1>
      <p class="rv d2">From the raised drying beds of Ethiopia's coffee highlands to our showroom and factory floor. Filter by business and click any photo to view it full size.</p>
      <div class="ctas rv d3">
        <a href="#photos" class="btn btn-sky">Browse the photos <span class="arr">→</span></a>
        <a href="#enquire" class="btn btn-ghost">Arrange a visit</a>
      </div>
    </div>

    <div class="gh-stage rv d2" aria-hidden="true">
      <div class="gh-ring" style="--n:{{ count($ring) }}">
        @foreach ($ring as $i => $photo)
        <div class="gh-card" style="--i:{{ $i }}">
          <div class="gh-face">
            <img src="{{ asset('assets/img/t/' . $photo['file']) }}" alt="" width="{{ $photo['w'] }}" height="{{ $photo['h'] }}" decoding="async" draggable="false">
            <span>{{ $photo['label'] }}</span>
          </div>
          <div class="gh-back"><b>RB</b><small>{{ ucfirst($photo['cat']) }}</small></div>
        </div>
        @endforeach
      </div>
      <div class="gh-floor"></div>
      <span class="gh-hint">Drag to spin</span>
    </div>

    <div class="hero-stats gh-stats rv d4">
      <div><b>{{ $photos->count() }}</b><small>Photographs</small></div>
      @foreach ($categories as $cat => $label)
      <div><b>{{ $counts[$cat] ?? 0 }}</b><small>{{ $label }}</small></div>
      @endforeach
    </div>
  </div>
</header>

{{-- CHAPTERS — one fanned photo deck per business; opens the filtered collection --}}
<section class="gal-chapters" id="chapters">
  <div class="wrap">
    <div class="gc-head">
      <span class="eyebrow rv">Three businesses</span>
      <h2 class="rv d1">Choose a <span class="serif">chapter.</span></h2>
    </div>
    <div class="gc-grid">
      @foreach ($chapters as $cat => $chapter)
      <a href="#{{ $cat }}" class="gc-card rv d{{ $loop->iteration }}" data-chapter="{{ $cat }}">
        <span class="gc-deck">
          @foreach ($chapter['covers'] as $k => $photo)
          <img src="{{ asset('assets/img/t/' . $photo['file']) }}" alt="" width="{{ $photo['w'] }}" height="{{ $photo['h'] }}" loading="lazy" style="--k:{{ $k }}">
          @endforeach
        </span>
        <span class="gc-info">
          <span class="gc-no">0{{ $loop->iteration }}</span>
          <b>{{ $chapter['label'] }}</b>
          <small>{{ implode(' · ', $chapter['tags']) }}</small>
          <span class="gc-meta"><em>{{ $chapter['count'] }}</em> photos <i>→</i></span>
        </span>
      </a>
      @endforeach
    </div>
  </div>
</section>

{{-- COLLECTION — filters: resources/js/pages/gallery.js · photo list: config/gallery.php --}}
<section id="photos" class="gal-photos">
  <div class="wrap">
    <div class="gp-head">
      <div>
        <span class="eyebrow rv">The collection</span>
        <p class="gal-count rv d1">Showing <b>{{ $photos->count() }}</b> <span class="serif">photographs</span></p>
      </div>
    </div>

    <div class="gf-bar">
      <div class="filters" role="tablist" aria-label="Filter photos">
        <span class="gf-ind" aria-hidden="true"></span>
        <button class="tab" role="tab" data-cat="all" aria-selected="true">All<i>{{ $photos->count() }}</i></button>
        @foreach ($categories as $cat => $label)
        <button class="tab" role="tab" data-cat="{{ $cat }}" aria-selected="false">{{ $label }}<i>{{ $counts[$cat] ?? 0 }}</i></button>
        @endforeach
      </div>
    </div>

    <div class="gal-grid" data-lightbox>
      @foreach ($photos as $photo)
      @php $wide = $loop->index % 5 === 0 && $photo['w'] / $photo['h'] >= 1.3; @endphp
      <figure class="gp{{ $wide ? ' wide' : '' }}" data-cat="{{ $photo['cat'] }}" data-label="{{ $photo['label'] }}" data-tilt>
        <div class="gp-in">
          <img src="{{ asset('assets/img/t/' . $photo['file']) }}" alt="{{ $photo['caption'] }}" width="{{ $photo['w'] }}" height="{{ $photo['h'] }}" data-full="{{ asset('assets/img/' . $photo['file']) }}" loading="lazy">
          <figcaption>
            <span class="gp-no">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
            <span class="gp-tag">{{ $categories[$photo['cat']] }} · {{ $photo['label'] }}</span>
            <b>{{ $photo['caption'] }}</b>
          </figcaption>
          <span class="gp-zoom" aria-hidden="true">⤢</span>
        </div>
      </figure>
      @endforeach
    </div>
  </div>
</section>

{{-- VISIT — closing invitation (copy from the former CTA band) --}}
<section class="gal-visit" id="enquire">
  <div class="wrap">
    <div class="gv-box rv">
      <div class="gv-stack" aria-hidden="true">
        <img src="{{ asset('assets/img/t/mfg-facility-overview.jpg') }}" alt="" width="800" height="533" loading="lazy" class="s3">
        <img src="{{ asset('assets/img/t/coffee-beds-wide.jpg') }}" alt="" width="600" height="800" loading="lazy" class="s2">
        <img src="{{ asset('assets/img/t/trade-executive-suite.jpg') }}" alt="" width="800" height="452" loading="lazy" class="s1">
      </div>
      <div class="gv-text on-dark">
        <span class="eyebrow">Let's work together</span>
        <h2>Want to See It <span class="serif">in Person?</span></h2>
        <p>Visit our trading showroom at Garad City Mall, or get in touch to arrange a visit to our coffee or manufacturing operations.</p>
        <ul class="gv-places">
          <li><b>Trading showroom</b><small>Garad City Mall</small></li>
          <li><b>Coffee</b><small>Operations at origin</small></li>
          <li><b>Manufacturing</b><small>Production plant</small></li>
        </ul>
        <div class="cta-row">
          <a href="{{ route('contact') }}" class="btn btn-sky">Contact us <span class="arr">→</span></a>
          <a href="tel:+251903444440" class="btn btn-ghost">Call +251 90 344 4440</a>
        </div>
      </div>
    </div>
  </div>
</section>

@endsection
