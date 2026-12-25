@php
    $menuBrands = \App\Brand::getAll('duso');
@endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() === 'ua' ? 'uk' : app()->getLocale() }}" dir="ltr">
<head>
    @hasSection('page_title')
        <title>@yield('page_title')</title>
    @else
        <title>@yield('title'){{ env('APP_NAME') }} - @lang('a.tagline')</title>
    @endif
    @yield('meta')
    @include('components.organization-jsonld')
    @include('layouts.inc.head')
    <style type="text/css">
        .dropcart__product-price{
            display: none;
        }
        .block-brands-carousel__slider .owl-carousel.owl-loaded.owl-drag .owl-stage-outer{
            max-height: 80px
        }
        .block-brands-carousel__slider .owl-carousel.owl-drag .owl-item{
            margin-top: -50px
        }
        .brands-in-catalog .owl-carousel.owl-drag .owl-item{
            max-height: 100px;
        }
        .footer-newsletter__social-link--whatsapp{
            background: #00e676;
            border-radius: 50%;
        }
        .footer-newsletter__social-link--viber{
            background: #7d50a2;
            border-radius: 50%;
        }
        .footer-newsletter__social-link--facebook-messenger{
            background: #0082fe;
            border-radius: 50%;
        }

        @media(max-width: 992px) {
            /* .show-on-mob-second-slide {
                margin-left: 7.5px;
            } */
            /* .show-on-mob-second-slide > div {
                height: unset !important
            } */
        }
        @media (max-width: 440px) {
            .mainpage-banners .side-banner {
                display: block !important;
            }
        }
        .topbar-link, .topbar-dropdown__btn {
            font-size: 15px
        }

        .brands-megamenu {
            width: 720px;
            max-width: calc(100vw - 30px);
            padding: 10px 12px !important;
            background: #fff;
            box-shadow: 0 5px 15px rgba(0, 0, 0, .2);
            z-index: 20;
        }

        .nav-links__item--brands .brands-megamenu {
            left: 0 !important;
            right: auto !important;
            position: absolute !important;
        }

        .nav-links__item--brands {
            position: relative !important;
        }

        .brands-megamenu__columns {
            display: flex;
            flex-wrap: nowrap;
            gap: 12px;
        }

        .brands-megamenu__column {
            flex: 1 1 0;
            min-width: 0;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .brands-megamenu__link {
            display: block;
            padding: 4px 7px;
            color: #333;
            font-size: 13px;
            line-height: 1.15;
            white-space: normal;
        }

        .brands-megamenu__link:hover {
            color: #cc3333;
            background: #f7f7f7;
        }

        @media (max-width: 1199px) {
            .brands-megamenu {
                width: 620px;
            }
        }
    </style>
</head>

<body>
    @include('layouts.inc.quickview')
    @include('layouts.inc.mobileheader')

    <div class="site">
        @include('layouts.inc.header')
        <div class="site__body">
            @yield('content')
        </div>
        @include('components.subscribe')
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
    })(window,document,'https://cdn.bitrix24.eu/b2874427/crm/site_button/loader_3_a3k8mq.js');
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>
<script type="text/javascript">
    $('#phone-a').mask('+38 (000) 000 00 00');
    $('.grecaptcha-badge').css('right', '-250px');
</script>
<style type="text/css">
    div.b24-widget-button-wrapper.b24-widget-button-position-bottom-right.b24-widget-button-visible{
        margin-right: -25px;
        margin-bottom: -25px;
    }
</style>
</html>
