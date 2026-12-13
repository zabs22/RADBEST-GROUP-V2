{{--
    Floating contact dock, bottom-right of every page (styles: resources/css/components/contact-dock.css).
    Numbers and handles live in config/site.php → 'contact'. The WhatsApp message is pre-filled
    with the page the visitor was on, so the team knows what the enquiry is about.
--}}
@php
    $c = config('site.contact');
    $wa = 'https://wa.me/'.$c['whatsapp'].'?text='.rawurlencode("Hello RAD Best, I'd like to make an enquiry (via ".url()->current().").");
@endphp
<nav class="dock" aria-label="Contact RAD Best">
  <a class="dock-btn dock-mail" href="mailto:{{ $c['email'] }}?subject={{ rawurlencode('Enquiry from the RAD Best website') }}" aria-label="Email {{ $c['email'] }}">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3.5 7 8.5 6 8.5-6"/></svg>
    <span class="dock-tip">Email us</span>
  </a>
  <a class="dock-btn dock-call" href="tel:{{ $c['phone_tel'] }}" aria-label="Call {{ $c['phone_label'] }}">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 4h3.5l1.7 4.3-2.2 1.4a11 11 0 0 0 5.3 5.3l1.4-2.2L19 14.5V18a2 2 0 0 1-2 2A13 13 0 0 1 3 6a2 2 0 0 1 2-2z"/></svg>
    <span class="dock-tip">Call {{ $c['phone_label'] }}</span>
  </a>
  <a class="dock-btn dock-tg" href="{{ $c['telegram'] }}" target="_blank" rel="noopener" aria-label="Chat on Telegram">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" aria-hidden="true"><path d="M21 3 10.5 13.5M21 3l-6.5 18-4-7.5L3 9.5z"/></svg>
    <span class="dock-tip">Telegram</span>
  </a>
  <a class="dock-btn dock-wa" href="{{ $wa }}" target="_blank" rel="noopener" aria-label="Chat on WhatsApp">
    <svg viewBox="0 0 32 32" fill="currentColor" aria-hidden="true"><path d="M16 3.2A12.7 12.7 0 0 0 5.1 22.4L3.3 28.8l6.6-1.7A12.7 12.7 0 1 0 16 3.2zm0 2.3a10.4 10.4 0 1 1-5.3 19.4l-.4-.2-3.9 1 1-3.8-.3-.4A10.4 10.4 0 0 1 16 5.5zm-4 5.2c-.3 0-.7.1-1 .5-.4.4-1.3 1.3-1.3 3.1s1.3 3.6 1.5 3.8c.2.3 2.6 4.1 6.4 5.6 3.2 1.2 3.8.9 4.5.8.7-.1 2.2-.9 2.5-1.8.3-.9.3-1.6.2-1.8-.1-.2-.4-.3-.8-.5l-2.6-1.3c-.4-.1-.6-.2-.9.2-.3.4-1 1.3-1.2 1.5-.2.3-.4.3-.8.1-.4-.2-1.6-.6-3-1.8-1.1-1-1.9-2.2-2.1-2.6-.2-.4 0-.6.2-.8l.6-.7c.2-.2.2-.4.4-.6.1-.3.1-.5 0-.7l-1.2-3c-.3-.7-.6-.7-.9-.7z"/></svg>
    <span class="dock-tip">WhatsApp</span>
  </a>
</nav>
