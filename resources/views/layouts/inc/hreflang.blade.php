@php
    $hreflangUrls = [
        'uk' => \App\Support\SeoCanonical::alternateUrl(request(), 'ua'),
        'ru' => \App\Support\SeoCanonical::alternateUrl(request(), 'ru'),
    ];
@endphp

@foreach($hreflangUrls as $hreflang => $hreflangUrl)
    @if($hreflangUrl)
        <link rel="alternate" hreflang="{{ $hreflang }}" href="{{ $hreflangUrl }}">
    @endif
@endforeach
@php
    $xDefaultUrl = $hreflangUrls['uk'] ?: ($hreflangUrls['ru'] ?: \App\Support\SeoCanonical::url(request()));
@endphp
<link rel="alternate" hreflang="x-default" href="{{ $xDefaultUrl }}">
