@php
    $hreflangPath = trim(request()->path(), '/');
    $hreflangSegments = $hreflangPath === '' ? [] : explode('/', $hreflangPath);

    if (!empty($hreflangSegments) && in_array($hreflangSegments[0], ['ua', 'ru'], true)) {
        array_shift($hreflangSegments);
    }

    $hreflangSuffix = implode('/', $hreflangSegments);
    $hreflangUrls = [
        'uk' => url('ua' . ($hreflangSuffix !== '' ? '/' . $hreflangSuffix : '')),
        'ru' => url('ru' . ($hreflangSuffix !== '' ? '/' . $hreflangSuffix : '')),
    ];
@endphp

@foreach($hreflangUrls as $hreflang => $hreflangUrl)
    <link rel="alternate" hreflang="{{ $hreflang }}" href="{{ $hreflangUrl }}">
@endforeach
<link rel="alternate" hreflang="x-default" href="{{ $hreflangUrls['uk'] }}">
