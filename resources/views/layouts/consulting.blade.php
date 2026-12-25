<!DOCTYPE html>
<html lang="{{ app()->getLocale() === 'ua' ? 'uk' : app()->getLocale() }}" dir="ltr">
<head>
    <title>@yield('title'){{ env('APP_NAME') }} - @lang('a.tagline')</title>
    @yield('meta')
    @include('layouts.inc.head')
    <style type="text/css">
        .slider-arrow{
            background: transparent !important
        }
        body > div.site > div:nth-child(5){
            display: none;
        }
        body, html, .site{
            max-width: 100%;
            overflow-x: hidden;
            background: white;
        }
        .site__body{
            background: white !important;
        }

        section.help{
            background-image: url(https://oldsite.duso.ua/assets/images/bgs/11.png);
            margin-top:-1px
        }

        @media(max-width: 560px){
            .business-top-text{
                font-size: 21px
            }
            .business-top-img{
                width: 270px
            }
        }
        @media(max-width: 992px){
            section.help{
                background-image: url(https://oldsite.duso.ua/assets/images/bgs/15.png);
                margin-top:-1px
            }
        }
    </style>
</head>

<body class="consulting">
    @include('layouts.inc.quickview')
    @include('layouts.inc.mobileheader')

    <div class="site">
        @include('layouts.inc.header')
        <div class="site__body">
            @yield('content')
        </div>
        @include('layouts.inc.footer')
    </div>
    <div class="hover-overlay"></div>
</body>

<script src="/vendor/desoslide/jquery.desoslide.min.js"></script>
<script src="/js/helpers.js"></script>
<script src="/js/geo.js" async></script>
@yield('scripts')
<script>
    (function(w,d,u){
        var s=d.createElement('script');s.async=true;s.src=u+'?'+(Date.now()/60000|0);
        var h=d.getElementsByTagName('script')[0];h.parentNode.insertBefore(s,h);
    })(window,document,'https://cdn.bitrix24.ua/b2874427/crm/site_button/loader_3_a3k8mq.js');
</script>
<style type="text/css">
    div.b24-widget-button-wrapper.b24-widget-button-position-bottom-right.b24-widget-button-visible{
        margin-right: -25px;
        margin-bottom: -25px;
    }
</style>
</html>
