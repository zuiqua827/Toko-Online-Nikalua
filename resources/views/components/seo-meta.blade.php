@props([
    'title' => null,
    'description' => 'Nikalua Cafe — Tempat di mana setiap cangkir kopi bercerita. Kopi pilihan, makanan lezat, dan suasana nyaman. Pesan sekarang dan dapatkan pengiriman ke rumahmu.',
    'image' => null,
    'canonical' => null,
    'type' => 'website',
    'keywords' => 'nikalua cafe, kopi specialty, coffee shop, kopi nusantara, dessert, cafe jakarta',
    'robots' => 'index, follow',
])

@php
$siteName = 'Nikalua Cafe';
$pageTitle = $title ? $title . ' — ' . $siteName : $siteName . ' — Where Every Sip Tells a Story';
$canonicalUrl = $canonical ?? url()->current();
$ogImage = $image ?? asset('favicon.svg');
@endphp

{{-- Basic Meta --}}
<meta name="description" content="{{ $description }}">
<meta name="keywords" content="{{ $keywords }}">
<meta name="robots" content="{{ $robots }}">
<meta name="author" content="Nikalua Cafe">
<meta name="theme-color" content="#1C0A00">

{{-- Canonical --}}
<link rel="canonical" href="{{ $canonicalUrl }}">

{{-- Open Graph --}}
<meta property="og:site_name" content="{{ $siteName }}">
<meta property="og:title" content="{{ $pageTitle }}">
<meta property="og:description" content="{{ $description }}">
<meta property="og:type" content="{{ $type }}">
<meta property="og:url" content="{{ $canonicalUrl }}">
<meta property="og:image" content="{{ $ogImage }}">
<meta property="og:locale" content="id_ID">

{{-- Twitter Card --}}
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $pageTitle }}">
<meta name="twitter:description" content="{{ $description }}">
<meta name="twitter:image" content="{{ $ogImage }}">

{{-- Structured Data: Organization --}}
<script type="application/ld+json">
{
    "@@context": "https://schema.org",
    "@@type": "Organization",
    "name": "Nikalua Cafe",
    "url": "{{ url('/') }}",
    "logo": "{{ asset('favicon.svg') }}",
    "description": "Tempat di mana setiap cangkir kopi bercerita.",
    "sameAs": [
        "https://instagram.com/nikalua",
        "https://facebook.com/nikalua"
    ],
    "contactPoint": {
        "@@type": "ContactPoint",
        "telephone": "+62-81x-xxx-xxx",
        "contactType": "customer service",
        "availableLanguage": "Indonesian"
    }
}
</script>

{{-- Structured Data: WebSite --}}
<script type="application/ld+json">
{
    "@@context": "https://schema.org",
    "@@type": "WebSite",
    "url": "{{ url('/') }}",
    "name": "Nikalua Cafe",
    "potentialAction": {
        "@@type": "SearchAction",
        "target": "{{ url('/products') }}?search={search_term_string}",
        "query-input": "required name=search_term_string"
    }
}
</script>

