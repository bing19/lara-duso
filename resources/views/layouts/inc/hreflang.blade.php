@php
    $hreflangUrls = [
        'uk' => \App\Support\SeoCanonical::alternateUrl(request(), 'ua'),
        'ru' => \App\Support\SeoCanonical::alternateUrl(request(), 'ru'),
    ];
@endphp

@foreach($hreflangUrls as $hreflang => $hreflangUrl)
    <link rel="alternate" hreflang="{{ $hreflang }}" href="{{ $hreflangUrl }}">
@endforeach
<link rel="alternate" hreflang="x-default" href="{{ $hreflangUrls['uk'] }}">
