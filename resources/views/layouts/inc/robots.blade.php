@php
    $seoPathSegments = array_values(array_filter(explode('/', trim(request()->path(), '/')), 'strlen'));

    if (!empty($seoPathSegments) && in_array($seoPathSegments[0], ['ua', 'ru'], true)) {
        array_shift($seoPathSegments);
    }

    $seoFirstSegment = $seoPathSegments[0] ?? '';
    $seoNoindex = in_array($seoFirstSegment, [
        'cart',
        'checkout',
        'wishlist',
        'compare',
        'account',
        'sign-in',
        'sign-up',
        'password-reset',
        'order',
        'search',
    ], true);

    if (in_array($seoFirstSegment, ['products', 'brands'], true)
        && request()->hasAny(['brand', 'brands', 'sort', 'results', 'page'])) {
        $seoNoindex = true;
    }
@endphp

@if($seoNoindex)
    <meta name="robots" content="noindex,follow">
@endif
