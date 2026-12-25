<!DOCTYPE html>
<html lang="{{ app()->getLocale() === 'ua' ? 'uk' : app()->getLocale() }}" dir="ltr">
<head>
    <title>@yield('title') Каталог DUSO</title>
    @yield('meta')
    @include('layouts.inc.head')
</head>

<body>
    <div class="site">
        <div class="site__body">
            @yield('content')
        </div>
    </div>
</body>

<script src="https://cdn.jsdelivr.net/npm/ip-geolocation-api-jquery-sdk@1.0.3/ipgeolocation.min.js"></script>
<script src="/vendor/desoslide/jquery.desoslide.min.js"></script>
<script src="/js/helpers.js"></script>

@yield('scripts')
</html>
